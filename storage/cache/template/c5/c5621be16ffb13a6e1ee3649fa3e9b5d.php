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

/* extension/extra_tab/admin/view/template/module/extra_tab_list.twig */
class __TwigTemplate_4d5eec82ce7c77719ee4b4db5a1088db extends Template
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
        yield ($context["column_name"] ?? null);
        yield "</td>
        <td class=\"text-start\">";
        // line 6
        yield ($context["column_note"] ?? null);
        yield "</td>
        <td class=\"text-start\">";
        // line 7
        yield ($context["column_input_type"] ?? null);
        yield "</td>
        <td class=\"text-end\">";
        // line 8
        yield ($context["column_sort_order"] ?? null);
        yield "</td>
        <td class=\"text-start\">";
        // line 9
        yield ($context["column_status"] ?? null);
        yield "</td>
        <td class=\"text-end\">";
        // line 10
        yield ($context["column_action"] ?? null);
        yield "</td>
      </tr>
    </thead>
    <tbody>
      ";
        // line 14
        if (($context["tabs"] ?? null)) {
            // line 15
            yield "        ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["tabs"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["tab"]) {
                // line 16
                yield "          <tr>
            <td class=\"text-start\">";
                // line 17
                yield CoreExtension::getAttribute($this->env, $this->source, $context["tab"], "name", [], "any", false, false, false, 17);
                yield "</td>
            <td class=\"text-start\"><span class=\"fst-italic\" style=\"color: #6f42c1;\">";
                // line 18
                yield CoreExtension::getAttribute($this->env, $this->source, $context["tab"], "note", [], "any", false, false, false, 18);
                yield "</span></td>
            <td class=\"text-start\">";
                // line 19
                yield CoreExtension::getAttribute($this->env, $this->source, $context["tab"], "input_type", [], "any", false, false, false, 19);
                yield "</td>
            <td class=\"text-end\">";
                // line 20
                yield CoreExtension::getAttribute($this->env, $this->source, $context["tab"], "sort_order", [], "any", false, false, false, 20);
                yield "</td>
            <td class=\"text-start\">
              ";
                // line 22
                if (CoreExtension::getAttribute($this->env, $this->source, $context["tab"], "enabled", [], "any", false, false, false, 22)) {
                    // line 23
                    yield "                <span class=\"badge bg-success\">";
                    yield CoreExtension::getAttribute($this->env, $this->source, $context["tab"], "status", [], "any", false, false, false, 23);
                    yield "</span>
              ";
                } else {
                    // line 25
                    yield "                <span class=\"badge bg-warning\">";
                    yield CoreExtension::getAttribute($this->env, $this->source, $context["tab"], "status", [], "any", false, false, false, 25);
                    yield "</span>
              ";
                }
                // line 27
                yield "            </td>
            <td class=\"text-end text-nowrap\">
              <button type=\"button\" data-id=\"";
                // line 29
                yield CoreExtension::getAttribute($this->env, $this->source, $context["tab"], "extra_tab_id", [], "any", false, false, false, 29);
                yield "\" data-bs-toggle=\"tooltip\" title=\"";
                yield ($context["button_edit"] ?? null);
                yield "\" class=\"btn btn-primary btn-sm extra-tab-edit\"><i class=\"fa-solid fa-pencil\"></i></button>
              <button type=\"button\" data-id=\"";
                // line 30
                yield CoreExtension::getAttribute($this->env, $this->source, $context["tab"], "extra_tab_id", [], "any", false, false, false, 30);
                yield "\" data-bs-toggle=\"tooltip\" title=\"";
                yield ($context["button_delete"] ?? null);
                yield "\" class=\"btn btn-danger btn-sm extra-tab-delete\"><i class=\"fa-regular fa-trash-can\"></i></button>
            </td>
          </tr>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['tab'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 34
            yield "      ";
        } else {
            // line 35
            yield "        <tr>
          <td class=\"text-center\" colspan=\"6\">";
            // line 36
            yield ($context["text_no_results"] ?? null);
            yield "</td>
        </tr>
      ";
        }
        // line 39
        yield "    </tbody>
  </table>
</div>
<div class=\"row\">
  <div class=\"col-sm-6 text-start\">";
        // line 43
        yield ($context["pagination"] ?? null);
        yield "</div>
  <div class=\"col-sm-6 text-end\">";
        // line 44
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
        return "extension/extra_tab/admin/view/template/module/extra_tab_list.twig";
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
        return array (  160 => 44,  156 => 43,  150 => 39,  144 => 36,  141 => 35,  138 => 34,  126 => 30,  120 => 29,  116 => 27,  110 => 25,  104 => 23,  102 => 22,  97 => 20,  93 => 19,  89 => 18,  85 => 17,  82 => 16,  77 => 15,  75 => 14,  68 => 10,  64 => 9,  60 => 8,  56 => 7,  52 => 6,  48 => 5,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<div class=\"table-responsive\">
  <table class=\"table table-bordered table-hover\">
    <thead>
      <tr>
        <td class=\"text-start\">{{ column_name }}</td>
        <td class=\"text-start\">{{ column_note }}</td>
        <td class=\"text-start\">{{ column_input_type }}</td>
        <td class=\"text-end\">{{ column_sort_order }}</td>
        <td class=\"text-start\">{{ column_status }}</td>
        <td class=\"text-end\">{{ column_action }}</td>
      </tr>
    </thead>
    <tbody>
      {% if tabs %}
        {% for tab in tabs %}
          <tr>
            <td class=\"text-start\">{{ tab.name }}</td>
            <td class=\"text-start\"><span class=\"fst-italic\" style=\"color: #6f42c1;\">{{ tab.note }}</span></td>
            <td class=\"text-start\">{{ tab.input_type }}</td>
            <td class=\"text-end\">{{ tab.sort_order }}</td>
            <td class=\"text-start\">
              {% if tab.enabled %}
                <span class=\"badge bg-success\">{{ tab.status }}</span>
              {% else %}
                <span class=\"badge bg-warning\">{{ tab.status }}</span>
              {% endif %}
            </td>
            <td class=\"text-end text-nowrap\">
              <button type=\"button\" data-id=\"{{ tab.extra_tab_id }}\" data-bs-toggle=\"tooltip\" title=\"{{ button_edit }}\" class=\"btn btn-primary btn-sm extra-tab-edit\"><i class=\"fa-solid fa-pencil\"></i></button>
              <button type=\"button\" data-id=\"{{ tab.extra_tab_id }}\" data-bs-toggle=\"tooltip\" title=\"{{ button_delete }}\" class=\"btn btn-danger btn-sm extra-tab-delete\"><i class=\"fa-regular fa-trash-can\"></i></button>
            </td>
          </tr>
        {% endfor %}
      {% else %}
        <tr>
          <td class=\"text-center\" colspan=\"6\">{{ text_no_results }}</td>
        </tr>
      {% endif %}
    </tbody>
  </table>
</div>
<div class=\"row\">
  <div class=\"col-sm-6 text-start\">{{ pagination }}</div>
  <div class=\"col-sm-6 text-end\">{{ results }}</div>
</div>
", "extension/extra_tab/admin/view/template/module/extra_tab_list.twig", "D:\\XAMPP\\htdocs\\final-demo\\extension\\extra_tab\\admin\\view\\template\\module\\extra_tab_list.twig");
    }
}
