<?php

namespace Drupal\financial_bridge\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Form\FormBuilderInterface;
use Drupal\Core\Database\Database;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\financial_bridge\Form\InvoiceImportForm;
use Drupal\financial_bridge\Form\CustomerImportForm;

/**
 * Returns responses for Financial Bridge routes.
 */
class FinancialBridgeController extends ControllerBase {

  /**
   * The form builder.
   *
   * @var \Drupal\Core\Form\FormBuilderInterface
   */
  protected $formBuilder;

  /**
   * Constructs a FinancialBridgeController object.
   *
   * @param \Drupal\Core\Form\FormBuilderInterface $form_builder
   *   The form builder.
   */
  public function __construct(FormBuilderInterface $form_builder) {
    $this->formBuilder = $form_builder;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('form_builder')
    );
  }

  /**
   * Builds the response.
   */
  public function content() {
    $build = [
      '#theme' => 'financial_bridge_page',
      '#title' => $this->t('Financial Bridge'),
      '#content' => NULL,
    ];

    return $build;
  }

  /**
   * Builds the invoice import page.
   */
  public function importInvoice() {
    $form = $this->formBuilder->getForm(InvoiceImportForm::class);
    
    $build = [
      '#theme' => 'financial_bridge_import_page',
      '#title' => $this->t('Import Invoices'),
      '#form' => $form,
    ];

    return $build;
  }

  /**
   * Builds the invoice list page.
   */
  public function invoiceList() {
    $connection = Database::getConnection();
    $schema = $connection->schema();
    
    // Build field list - check if account_no exists
    $fields = ['id', 'invoice_number', 'invoice_date', 'isActive', 'isDeleted'];
    if ($schema->fieldExists('fb_invoices', 'account_no')) {
      $fields[] = 'account_no';
    }
    
    // Query invoices (excluding deleted ones)
    $query = $connection->select('fb_invoices', 'fb')
      ->fields('fb', $fields)
      ->condition('fb.isDeleted', 0, '=')
      ->orderBy('fb.id', 'DESC');
    
    $invoices = $query->execute()->fetchAll();
    
    // Format invoice data and calculate stats
    $invoice_list = [];
    $active_count = 0;
    $inactive_count = 0;
    
    foreach ($invoices as $invoice) {
      if ($invoice->isActive == 1) {
        $active_count++;
      }
      else {
        $inactive_count++;
      }
      
      $invoice_date_formatted = '';
      if (!empty($invoice->invoice_date)) {
        try {
          $invoice_date_formatted = date('Y-m-d H:i:s', strtotime($invoice->invoice_date));
        }
        catch (\Exception $e) {
          $invoice_date_formatted = '';
        }
      }
      
      $invoice_list[] = [
        'id' => $invoice->id ?? 0,
        'invoice_number' => $invoice->invoice_number ?? '',
        'invoice_date' => $invoice_date_formatted,
        'account_no' => $invoice->account_no ?? '',
        'isActive' => $invoice->isActive ?? 1,
      ];
    }
    
    $total_count = count($invoice_list);
    
    $build = [
      '#theme' => 'financial_bridge_invoice_list',
      '#title' => $this->t('Invoice List'),
      '#invoices' => $invoice_list,
      '#stats' => [
        'total' => $total_count,
        'active' => $active_count,
        'inactive' => $inactive_count,
      ],
    ];

    return $build;
  }

  /**
   * Builds the customer import page.
   */
  public function importCustomer() {
    $form = $this->formBuilder->getForm(CustomerImportForm::class);
    
    $build = [
      '#theme' => 'financial_bridge_customer_import_page',
      '#title' => $this->t('Import Customers'),
      '#form' => $form,
    ];

    return $build;
  }

  /**
   * Builds the customer list page.
   */
  public function customerList() {
    $connection = Database::getConnection();
    
    // Query customers (excluding deleted ones)
    $query = $connection->select('fb_customer', 'fb')
      ->fields('fb', ['id', 'account_no', 'account_name', 'account_email', 'credit_limit', 'isActive', 'isDeleted'])
      ->condition('fb.isDeleted', 0, '=')
      ->orderBy('fb.id', 'DESC');
    
    $customers = $query->execute()->fetchAll();
    
    // Format customer data and calculate stats
    $customer_list = [];
    $active_count = 0;
    $inactive_count = 0;
    
    foreach ($customers as $customer) {
      if ($customer->isActive == 1) {
        $active_count++;
      }
      else {
        $inactive_count++;
      }
      
      $customer_list[] = [
        'id' => $customer->id,
        'account_no' => $customer->account_no,
        'account_name' => $customer->account_name,
        'account_email' => $customer->account_email,
        'credit_limit' => number_format((float) $customer->credit_limit, 2, '.', ','),
        'isActive' => $customer->isActive,
      ];
    }
    
    $total_count = count($customer_list);
    
    $build = [
      '#theme' => 'financial_bridge_customer_list',
      '#title' => $this->t('Customer List'),
      '#customers' => $customer_list,
      '#stats' => [
        'total' => $total_count,
        'active' => $active_count,
        'inactive' => $inactive_count,
      ],
    ];

    return $build;
  }

  /**
   * Builds the payment process page.
   */
  public function processPayment() {
    $request = \Drupal::request();
    $account_no = $request->query->get('account_no', '');
    $invoices = [];
    
    // Query invoices if account number is provided
    if (!empty($account_no)) {
      $connection = Database::getConnection();
      $schema = $connection->schema();
      
      // Check if account_no field exists
      $account_no_field_exists = $schema->fieldExists('fb_invoices', 'account_no');
      
      // Build field list
      $fields = ['id', 'invoice_number', 'invoice_date', 'isActive', 'isDeleted'];
      if ($account_no_field_exists) {
        $fields[] = 'account_no';
      }
      
      // Query invoices for the specified account number
      $query = $connection->select('fb_invoices', 'fb')
        ->fields('fb', $fields)
        ->condition('fb.isDeleted', 0, '=');
      
      // Only filter by account_no if the field exists
      if ($account_no_field_exists) {
        $query->condition('fb.account_no', $account_no, '=');
      }
      
      $query->orderBy('fb.id', 'DESC');
      
      $invoice_results = $query->execute()->fetchAll();
      
      // Format invoice data
      foreach ($invoice_results as $invoice) {
        $invoice_date_formatted = '';
        if (!empty($invoice->invoice_date)) {
          try {
            $invoice_date_formatted = date('Y-m-d H:i:s', strtotime($invoice->invoice_date));
          }
          catch (\Exception $e) {
            $invoice_date_formatted = '';
          }
        }
        
        $invoices[] = [
          'id' => $invoice->id ?? 0,
          'invoice_number' => $invoice->invoice_number ?? '',
          'invoice_date' => $invoice_date_formatted,
          'account_no' => $invoice->account_no ?? '',
          'isActive' => $invoice->isActive ?? 1,
        ];
      }
    }
    
    // Load Branch content type nodes
    $branches = [];
    try {
      $branch_nodes = \Drupal::entityTypeManager()
        ->getStorage('node')
        ->loadByProperties([
          'type' => 'branch',
          'status' => 1, // Only published nodes
        ]);
      
      // Sort by title
      uasort($branch_nodes, function($a, $b) {
        return strcmp($a->label(), $b->label());
      });
      
      // Format branch data
      foreach ($branch_nodes as $node) {
        $branches[] = [
          'nid' => $node->id(),
          'title' => $node->label(),
        ];
      }
    }
    catch (\Exception $e) {
      // If Branch content type doesn't exist, branches will be empty
      \Drupal::logger('financial_bridge')->warning('Branch content type not found or error loading branches: @message', ['@message' => $e->getMessage()]);
    }
    
    $build = [
      '#theme' => 'financial_bridge_payment_process',
      '#title' => $this->t('Process Payment'),
      '#account_no' => $account_no,
      '#invoices' => $invoices,
      '#branches' => $branches,
      '#cache' => [
        'contexts' => ['url.query_args:account_no'],
        'max-age' => 0,
      ],
    ];

    return $build;
  }

}

