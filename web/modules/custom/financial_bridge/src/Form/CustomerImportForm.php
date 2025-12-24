<?php

namespace Drupal\financial_bridge\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Database\Database;

/**
 * Form for importing customers from CSV file.
 */
class CustomerImportForm extends FormBase {

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'financial_bridge_customer_import_form';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state) {
    $form['#attributes'] = ['class' => ['customer-import-form']];

    $form['csv_file'] = [
      '#type' => 'file',
      '#title' => $this->t('Select CSV File'),
      '#description' => $this->t('Allowed extensions: csv, txt'),
      '#required' => TRUE,
      '#attributes' => [
        'accept' => '.csv,.txt',
      ],
    ];

    $form['actions'] = [
      '#type' => 'actions',
    ];

    $form['actions']['submit'] = [
      '#type' => 'submit',
      '#value' => $this->t('Import Customers'),
      '#button_type' => 'primary',
      '#attributes' => ['class' => ['btn-import']],
    ];

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function validateForm(array &$form, FormStateInterface $form_state) {
    $all_files = $this->getRequest()->files->get('files', []);
    
    if (empty($all_files['csv_file'])) {
      $form_state->setError($form['csv_file'], $this->t('Please select a CSV file to upload.'));
      return;
    }

    $uploaded_file = $all_files['csv_file'];
    
    // Validate file extension
    $filename = $uploaded_file->getClientOriginalName();
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    if (!in_array($ext, ['csv', 'txt'])) {
      $form_state->setError($form['csv_file'], $this->t('Only CSV and TXT files are allowed.'));
      return;
    }
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    $all_files = $this->getRequest()->files->get('files', []);
    
    if (empty($all_files['csv_file'])) {
      $this->messenger()->addError($this->t('Please select a CSV file to upload.'));
      return;
    }

    /** @var \Symfony\Component\HttpFoundation\File\UploadedFile $uploaded_file */
    $uploaded_file = $all_files['csv_file'];
    $file_path = $uploaded_file->getRealPath();
    
    if (!file_exists($file_path)) {
      $this->messenger()->addError($this->t('File could not be uploaded.'));
      return;
    }

    // Read and process CSV file (comma-separated)
    $handle = fopen($file_path, 'r');
    if (!$handle) {
      $this->messenger()->addError($this->t('Could not open file for reading.'));
      return;
    }

    // Read header row (using comma as delimiter for CSV)
    $header = fgetcsv($handle, 0, ",");
    if (!$header) {
      $this->messenger()->addError($this->t('File is empty or invalid.'));
      fclose($handle);
      return;
    }

    // Normalize header (trim whitespace, convert to lowercase)
    $header = array_map(function($value) {
      return $value !== null ? trim((string) $value) : '';
    }, $header);
    $header = array_map('strtolower', $header);

    $imported = 0;
    $errors = 0;
    $row_number = 1;

    $connection = Database::getConnection();

    while (($data = fgetcsv($handle, 0, ",")) !== FALSE) {
      $row_number++;
      
      // Check if row is empty (all values are empty or whitespace)
      $is_empty_row = TRUE;
      foreach ($data as $value) {
        if ($value !== null && trim((string) $value) !== '') {
          $is_empty_row = FALSE;
          break;
        }
      }
      
      // Skip completely empty rows
      if ($is_empty_row) {
        continue;
      }
      
      if (count($data) < count($header)) {
        $errors++;
        continue;
      }

      // Map data to header
      $row_data = array_combine($header, $data);
      
      // Trim all values (handle null values)
      $row_data = array_map(function($value) {
        return $value !== null ? trim((string) $value) : '';
      }, $row_data);

      // Extract required fields
      $account_no = $row_data['account_no'] ?? '';
      $account_name = $row_data['account_name'] ?? '';
      $account_email = $row_data['account_email'] ?? '';
      $credit_limit = $row_data['credit_limit'] ?? '0';

      // Skip rows with empty account_no (required field)
      if (empty($account_no)) {
        continue;
      }

      // Validate and parse credit_limit
      $parsed_credit_limit = 0;
      if (!empty($credit_limit)) {
        $parsed_credit_limit = is_numeric($credit_limit) ? (float) $credit_limit : 0;
      }

      try {
        // Insert into database
        $connection->insert('fb_customer')
          ->fields([
            'account_no' => $account_no,
            'account_name' => $account_name ?: '',
            'account_email' => $account_email ?: '',
            'credit_limit' => $parsed_credit_limit,
            'isActive' => 1,
            'isDeleted' => 0,
          ])
          ->execute();

        $imported++;
      }
      catch (\Exception $e) {
        $errors++;
        \Drupal::logger('financial_bridge')->error('Error importing customer: @message', ['@message' => $e->getMessage()]);
      }
    }

    fclose($handle);

    // Display results
    if ($imported > 0) {
      $this->messenger()->addStatus($this->t('Successfully imported @count customer(s).', ['@count' => $imported]));
    }
    
    if ($errors > 0) {
      $this->messenger()->addWarning($this->t('@count row(s) had errors and were skipped.', ['@count' => $errors]));
    }

    if ($imported == 0 && $errors == 0) {
      $this->messenger()->addWarning($this->t('No data was imported. Please check your file format.'));
    }
  }

}

