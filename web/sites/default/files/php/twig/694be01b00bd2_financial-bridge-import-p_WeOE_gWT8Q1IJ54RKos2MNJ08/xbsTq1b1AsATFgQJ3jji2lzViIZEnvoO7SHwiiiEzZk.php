<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* modules/custom/financial_bridge/templates/financial-bridge-import-page.html.twig */
class __TwigTemplate_72a2a6f3f35d7b13b0526b21fe303b9b extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
        $this->sandbox = $this->extensions[SandboxExtension::class];
        $this->checkSecurity();
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 11
        yield "
<div class=\"financial-bridge-import-page\">
  <style>
    .financial-bridge-import-page {
      min-height: 100vh;
      padding: 24px 16px;
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
    }

    .financial-bridge-import-container {
      max-width: 800px;
      margin: 0 auto;
      background: #ffffff;
      border-radius: 16px;
      box-shadow: 0 16px 60px rgba(0, 0, 0, 0.3);
      overflow: hidden;
    }

    .financial-bridge-import-header {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: #ffffff;
      padding: 24px 24px;
      text-align: center;
      position: relative;
    }

    .financial-bridge-import-header h1 {
      margin: 0;
      font-size: 32px;
      font-weight: 700;
      letter-spacing: -1px;
      text-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
      color: #ffffff;
    }

    .financial-bridge-import-header p {
      margin: 16px 0 0 0;
      font-size: 16px;
      opacity: 0.95;
      font-weight: 300;
    }

    .financial-bridge-import-content {
      padding: 24px 24px;
    }

    .invoice-import-form .form-item {
      margin-bottom: 24px;
    }

    .invoice-import-form label {
      display: block;
      font-weight: 600;
      font-size: 14px;
      color: #212529;
      margin-bottom: 8px;
    }

    .invoice-import-form .description {
      font-size: 14px;
      color: #6c757d;
      margin-top: 8px;
      margin-bottom: 0;
    }

    .invoice-import-form input[type=\"file\"] {
      width: 100%;
      padding: 8px;
      border: 2px dashed #dee2e6;
      border-radius: 8px;
      font-size: 14px;
      transition: border-color 0.3s ease, background-color 0.3s ease;
      cursor: pointer;
    }

    .invoice-import-form input[type=\"file\"]:hover {
      border-color: #667eea;
      background-color: #f8f9fa;
    }

    .invoice-import-form input[type=\"file\"]:focus {
      border-color: #667eea;
      outline: none;
      box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .invoice-import-form .file-upload-wrapper {
      position: relative;
      display: inline-block;
      width: 100%;
    }

    .invoice-import-form .file-upload-button {
      display: inline-block;
      padding: 14px 28px;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: #ffffff;
      border: none;
      border-radius: 8px;
      font-size: 12px;
      font-weight: 600;
      cursor: pointer;
      transition: opacity 0.3s ease, transform 0.2s ease;
      text-align: center;
      width: 100%;
      margin-top: 8px;
    }

    .invoice-import-form .file-upload-button:hover {
      opacity: 0.9;
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(102, 126, 234, 0.3);
    }

    .invoice-import-form .form-actions {
      margin-top: 32px;
      padding-top: 24px;
      border-top: 2px solid #e9ecef;
    }

    .invoice-import-form .btn-import {
      display: inline-block;
      padding: 16px 24px;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: #ffffff;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: opacity 0.3s ease, transform 0.2s ease;
      box-shadow: 0 4px 8px rgba(102, 126, 234, 0.4);
      width: 100%;
      max-width: 300px;
      margin: 0 auto;
      display: block;
    }

    .invoice-import-form .btn-import:hover {
      opacity: 0.9;
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(102, 126, 234, 0.5);
    }

    .invoice-import-form .btn-import:active {
      transform: translateY(0);
    }

    .file-help-text {
      background: #e7f3ff;
      border: 1px solid #b3d9ff;
      border-radius: 6px;
      padding: 8px;
      margin-top: 8px;
      font-size: 12px;
      color: #004085;
    }

    .file-help-text strong {
      display: block;
      margin-bottom: 8px;
      font-weight: 600;
    }

    .file-help-text ul {
      margin: 8px 0 0 16px;
      padding: 0;
    }

    .file-help-text li {
      margin-bottom: 4px;
    }

    .back-link {
      position: absolute;
      top: 16px;
      left: 16px;
      display: inline-block;
      padding: 8px 16px;
      color: #ffffff;
      text-decoration: none;
      font-weight: 600;
      font-size: 12px;
      transition: opacity 0.3s ease, transform 0.2s ease;
      background: rgba(255, 255, 255, 0.2);
      border-radius: 8px;
      backdrop-filter: blur(10px);
    }

    .back-link:hover {
      opacity: 0.9;
      transform: translateX(-3px);
      background: rgba(255, 255, 255, 0.3);
      text-decoration: none;
    }

    .next-link {
      position: absolute;
      top: 16px;
      right: 16px;
      display: inline-block;
      padding: 8px 16px;
      color: #ffffff;
      text-decoration: none;
      font-weight: 600;
      font-size: 12px;
      transition: opacity 0.3s ease, transform 0.2s ease;
      background: rgba(255, 255, 255, 0.2);
      border-radius: 8px;
      backdrop-filter: blur(10px);
    }

    .next-link:hover {
      opacity: 0.9;
      transform: translateX(3px);
      background: rgba(255, 255, 255, 0.3);
      text-decoration: none;
    }

    @media (max-width: 768px) {
      .financial-bridge-import-header {
        padding: 24px 16px;
      }

      .financial-bridge-import-header h1 {
        font-size: 32px;
      }

      .financial-bridge-import-content {
        padding: 24px 16px;
      }

      .back-link {
        top: 8px;
        left: 8px;
        padding: 8px 16px;
        font-size: 12px;
      }

      .next-link {
        top: 8px;
        right: 8px;
        padding: 8px 16px;
        font-size: 12px;
      }
    }
  </style>

  <div class=\"financial-bridge-import-container\">
    <div class=\"financial-bridge-import-header\">
      <a href=\"/financial-bridge\" class=\"back-link\">← Back</a>
      <a href=\"/financial-bridge/invoice/list\" class=\"next-link\">Next to Invoice List →</a>
      <h1>";
        // line 263
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ((array_key_exists("title", $context)) ? (Twig\Extension\CoreExtension::default(($context["title"] ?? null), "Import Invoices")) : ("Import Invoices")), "html", null, true);
        yield "</h1>
      <p>Upload a TSV file to import invoice data</p>
    </div>

    <div class=\"financial-bridge-import-content\">
      ";
        // line 268
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["form"] ?? null), "html", null, true);
        yield "
    </div>
  </div>
</div>

";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["title", "form"]);        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "modules/custom/financial_bridge/templates/financial-bridge-import-page.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  306 => 268,  298 => 263,  44 => 11,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "modules/custom/financial_bridge/templates/financial-bridge-import-page.html.twig", "/var/www/html/web/modules/custom/financial_bridge/templates/financial-bridge-import-page.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = [];
        static $filters = ["escape" => 263, "default" => 263];
        static $functions = [];

        try {
            $this->sandbox->checkSecurity(
                [],
                ['escape', 'default'],
                [],
                $this->source
            );
        } catch (SecurityError $e) {
            $e->setSourceContext($this->source);

            if ($e instanceof SecurityNotAllowedTagError && isset($tags[$e->getTagName()])) {
                $e->setTemplateLine($tags[$e->getTagName()]);
            } elseif ($e instanceof SecurityNotAllowedFilterError && isset($filters[$e->getFilterName()])) {
                $e->setTemplateLine($filters[$e->getFilterName()]);
            } elseif ($e instanceof SecurityNotAllowedFunctionError && isset($functions[$e->getFunctionName()])) {
                $e->setTemplateLine($functions[$e->getFunctionName()]);
            }

            throw $e;
        }

    }
}
