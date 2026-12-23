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

/* extension/b2b_contact/admin/view/template/module/b2b_contact_list.twig */
class __TwigTemplate_ed17c1719c25783a64c2bcf939c59fb9 extends Template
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
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield "<div class=\"table-responsive\">
  <table class=\"table table-bordered table-hover\">
    <thead>
      <tr>
        <td class=\"text-start\">";
        // line 5
        yield ($context["column_label"] ?? null);
        yield "</td>
        <td class=\"text-start\">";
        // line 6
        yield ($context["column_note"] ?? null);
        yield "</td>
        <td class=\"text-end\">";
        // line 7
        yield ($context["column_sort_order"] ?? null);
        yield "</td>
        <td class=\"text-start\">";
        // line 8
        yield ($context["column_status"] ?? null);
        yield "</td>
        <td class=\"text-end\">";
        // line 9
        yield ($context["column_action"] ?? null);
        yield "</td>
      </tr>
    </thead>
    <tbody>
      ";
        // line 13
        if (($context["contacts"] ?? null)) {
            // line 14
            yield "        ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["contacts"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["contact"]) {
                // line 15
                yield "          <tr>
            <td class=\"text-start\">";
                // line 16
                yield CoreExtension::getAttribute($this->env, $this->source, $context["contact"], "label", [], "any", false, false, false, 16);
                yield "</td>
            <td class=\"text-start\"><span class=\"fst-italic\" style=\"color: #6f42c1;\">";
                // line 17
                yield CoreExtension::getAttribute($this->env, $this->source, $context["contact"], "note", [], "any", false, false, false, 17);
                yield "</span></td>
            <td class=\"text-end\">";
                // line 18
                yield CoreExtension::getAttribute($this->env, $this->source, $context["contact"], "sort_order", [], "any", false, false, false, 18);
                yield "</td>
            <td class=\"text-start\">
              ";
                // line 20
                if (CoreExtension::getAttribute($this->env, $this->source, $context["contact"], "enabled", [], "any", false, false, false, 20)) {
                    // line 21
                    yield "                <span class=\"badge bg-success\">";
                    yield CoreExtension::getAttribute($this->env, $this->source, $context["contact"], "status", [], "any", false, false, false, 21);
                    yield "</span>
              ";
                } else {
                    // line 23
                    yield "                <span class=\"badge bg-warning\">";
                    yield CoreExtension::getAttribute($this->env, $this->source, $context["contact"], "status", [], "any", false, false, false, 23);
                    yield "</span>
              ";
                }
                // line 25
                yield "            </td>
            <td class=\"text-end text-nowrap\">
              <button type=\"button\" data-id=\"";
                // line 27
                yield CoreExtension::getAttribute($this->env, $this->source, $context["contact"], "b2b_contact_id", [], "any", false, false, false, 27);
                yield "\" data-bs-toggle=\"tooltip\" title=\"";
                yield ($context["button_edit"] ?? null);
                yield "\" class=\"btn btn-primary btn-sm b2b-edit\"><i class=\"fa-solid fa-pencil\"></i></button>
              <button type=\"button\" data-id=\"";
                // line 28
                yield CoreExtension::getAttribute($this->env, $this->source, $context["contact"], "b2b_contact_id", [], "any", false, false, false, 28);
                yield "\" data-bs-toggle=\"tooltip\" title=\"";
                yield ($context["button_delete"] ?? null);
                yield "\" class=\"btn btn-danger btn-sm b2b-delete\"><i class=\"fa-regular fa-trash-can\"></i></button>
            </td>
          </tr>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['contact'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 32
            yield "      ";
        } else {
            // line 33
            yield "        <tr>
          <td class=\"text-center\" colspan=\"5\">";
            // line 34
            yield ($context["text_no_results"] ?? null);
            yield "</td>
        </tr>
      ";
        }
        // line 37
        yield "    </tbody>
  </table>
</div>
<div class=\"row\">
  <div class=\"col-sm-6 text-start\">";
        // line 41
        yield ($context["pagination"] ?? null);
        yield "</div>
  <div class=\"col-sm-6 text-end\">";
        // line 42
        yield ($context["results"] ?? null);
        yield "</div>
</div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "extension/b2b_contact/admin/view/template/module/b2b_contact_list.twig";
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
        return array (  152 => 42,  148 => 41,  142 => 37,  136 => 34,  133 => 33,  130 => 32,  118 => 28,  112 => 27,  108 => 25,  102 => 23,  96 => 21,  94 => 20,  89 => 18,  85 => 17,  81 => 16,  78 => 15,  73 => 14,  71 => 13,  64 => 9,  60 => 8,  56 => 7,  52 => 6,  48 => 5,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<div class=\"table-responsive\">
  <table class=\"table table-bordered table-hover\">
    <thead>
      <tr>
        <td class=\"text-start\">{{ column_label }}</td>
        <td class=\"text-start\">{{ column_note }}</td>
        <td class=\"text-end\">{{ column_sort_order }}</td>
        <td class=\"text-start\">{{ column_status }}</td>
        <td class=\"text-end\">{{ column_action }}</td>
      </tr>
    </thead>
    <tbody>
      {% if contacts %}
        {% for contact in contacts %}
          <tr>
            <td class=\"text-start\">{{ contact.label }}</td>
            <td class=\"text-start\"><span class=\"fst-italic\" style=\"color: #6f42c1;\">{{ contact.note }}</span></td>
            <td class=\"text-end\">{{ contact.sort_order }}</td>
            <td class=\"text-start\">
              {% if contact.enabled %}
                <span class=\"badge bg-success\">{{ contact.status }}</span>
              {% else %}
                <span class=\"badge bg-warning\">{{ contact.status }}</span>
              {% endif %}
            </td>
            <td class=\"text-end text-nowrap\">
              <button type=\"button\" data-id=\"{{ contact.b2b_contact_id }}\" data-bs-toggle=\"tooltip\" title=\"{{ button_edit }}\" class=\"btn btn-primary btn-sm b2b-edit\"><i class=\"fa-solid fa-pencil\"></i></button>
              <button type=\"button\" data-id=\"{{ contact.b2b_contact_id }}\" data-bs-toggle=\"tooltip\" title=\"{{ button_delete }}\" class=\"btn btn-danger btn-sm b2b-delete\"><i class=\"fa-regular fa-trash-can\"></i></button>
            </td>
          </tr>
        {% endfor %}
      {% else %}
        <tr>
          <td class=\"text-center\" colspan=\"5\">{{ text_no_results }}</td>
        </tr>
      {% endif %}
    </tbody>
  </table>
</div>
<div class=\"row\">
  <div class=\"col-sm-6 text-start\">{{ pagination }}</div>
  <div class=\"col-sm-6 text-end\">{{ results }}</div>
</div>
", "extension/b2b_contact/admin/view/template/module/b2b_contact_list.twig", "D:\\XAMPP\\htdocs\\final-demo\\extension\\b2b_contact\\admin\\view\\template\\module\\b2b_contact_list.twig");
    }
}
