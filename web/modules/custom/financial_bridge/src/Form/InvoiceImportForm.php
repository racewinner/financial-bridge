<?php

namespace Drupal\financial_bridge\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Database\Database;

/**
 * Form for importing invoices from TSV file.
 */
class InvoiceImportForm extends FormBase {

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'financial_bridge_invoice_import_form';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state) {
    $form['#attributes'] = ['class' => ['invoice-import-form']];

    $form['tsv_file'] = [
      '#type' => 'file',
      '#title' => $this->t('Select TSV File'),
      '#description' => $this->t('Allowed extensions: tsv, txt'),
      '#required' => TRUE,
      '#attributes' => [
        'accept' => '.tsv,.txt',
      ],
    ];

    $form['actions'] = [
      '#type' => 'actions',
    ];

    $form['actions']['submit'] = [
      '#type' => 'submit',
      '#value' => $this->t('Import Invoices'),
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
    
    if (empty($all_files['tsv_file'])) {
      $form_state->setError($form['tsv_file'], $this->t('Please select a TSV file to upload.'));
      return;
    }

    $uploaded_file = $all_files['tsv_file'];
    
    // Validate file extension
    $filename = $uploaded_file->getClientOriginalName();
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    if (!in_array($ext, ['tsv', 'txt'])) {
      $form_state->setError($form['tsv_file'], $this->t('Only TSV and TXT files are allowed.'));
      return;
    }
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    $all_files = $this->getRequest()->files->get('files', []);
    
    if (empty($all_files['tsv_file'])) {
      $this->messenger()->addError($this->t('Please select a TSV file to upload.'));
      return;
    }

    /** @var \Symfony\Component\HttpFoundation\File\UploadedFile $uploaded_file */
    $uploaded_file = $all_files['tsv_file'];
    $file_path = $uploaded_file->getRealPath();
    
    if (!file_exists($file_path)) {
      $this->messenger()->addError($this->t('File could not be uploaded.'));
      return;
    }

    // Read and process TSV file
    $handle = fopen($file_path, 'r');
    if (!$handle) {
      $this->messenger()->addError($this->t('Could not open file for reading.'));
      return;
    }

    // Read header row
    $header = fgetcsv($handle, 0, "\t");
    if (!$header) {
      $this->messenger()->addError($this->t('File is empty or invalid.'));
      fclose($handle);
      return;
    }

    // Normalize header (trim whitespace, convert to lowercase)
    $header = array_map('trim', $header);
    $header = array_map('strtolower', $header);

    $imported = 0;
    $errors = 0;
    $row_number = 1;

    $connection = Database::getConnection();

    while (($data = fgetcsv($handle, 0, "\t")) !== FALSE) {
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
      $invoice_number = $row_data['invoice_number'] ?? '';
      $invoice_date = $row_data['invoice_date'] ?? '';
      $account_no = $row_data['account_no'] ?? '';

      // Skip rows with empty invoice_number (required field)
      if (empty($invoice_number)) {
        continue;
      }

      // Validate required fields
      if (empty($invoice_number)) {
        $errors++;
        continue;
      }

      // Parse invoice date
      $parsed_date = NULL;
      if (!empty($invoice_date)) {
        try {
          $date = new \DateTime($invoice_date);
          $parsed_date = $date->format('Y-m-d H:i:s');
        }
        catch (\Exception $e) {
          // Try alternative formats or use current date
          $parsed_date = date('Y-m-d H:i:s');
        }
      }
      else {
        $parsed_date = date('Y-m-d H:i:s');
      }

      try {
        // Insert into database
        $fields = [
          'invoice_number' => $invoice_number,
          'invoice_date' => $parsed_date,
          'isActive' => 1,
          'isDeleted' => 0,
        ];
        
        // Add account_no if provided
        if (!empty($account_no)) {
          $fields['account_no'] = $account_no;
        }
        
        $connection->insert('fb_invoices')
          ->fields($fields)
          ->execute();

        $imported++;
      }
      catch (\Exception $e) {
        $errors++;
        \Drupal::logger('financial_bridge')->error('Error importing invoice: @message', ['@message' => $e->getMessage()]);
      }
    }

    fclose($handle);

    // Display results
    if ($imported > 0) {
      $this->messenger()->addStatus($this->t('Successfully imported @count invoice(s).', ['@count' => $imported]));
    }
    
    if ($errors > 0) {
      $this->messenger()->addWarning($this->t('@count row(s) had errors and were skipped.', ['@count' => $errors]));
    }

    if ($imported == 0 && $errors == 0) {
      $this->messenger()->addWarning($this->t('No data was imported. Please check your file format.'));
    }
  }

}

