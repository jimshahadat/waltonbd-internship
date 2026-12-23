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

/* extension/admin_tweaks/admin/view/template/module/admin_tweaks_field.twig */
class __TwigTemplate_b9f2ae4e9ab938085df01496b87e4dcb extends Template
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
        yield "<div class=\"row mb-3\">
  <label for=\"";
        // line 2
        yield ($context["id"] ?? null);
        yield "\" class=\"col-sm-3 col-form-label\">";
        yield ($context["label"] ?? null);
        yield "</label>
  <div class=\"col-sm-9\">
    ";
        // line 4
        if ((($context["type"] ?? null) == "switch")) {
            // line 5
            yield "      <div class=\"form-check form-switch form-switch-lg\">
        <input type=\"hidden\" name=\"";
            // line 6
            yield ($context["name"] ?? null);
            yield "\" value=\"0\"/>
        <input type=\"checkbox\" name=\"";
            // line 7
            yield ($context["name"] ?? null);
            yield "\" value=\"1\" id=\"";
            yield ($context["id"] ?? null);
            yield "\" class=\"form-check-input\"";
            if (($context["value"] ?? null)) {
                yield " checked";
            }
            yield "/>
      </div>
    ";
        } elseif ((        // line 9
($context["type"] ?? null) == "select")) {
            // line 10
            yield "      <select name=\"";
            yield ($context["name"] ?? null);
            yield "\" id=\"";
            yield ($context["id"] ?? null);
            yield "\" class=\"form-select\">
        ";
            // line 11
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["options"] ?? null));
            foreach ($context['_seq'] as $context["key"] => $context["option"]) {
                // line 12
                yield "          <option value=\"";
                yield $context["key"];
                yield "\"";
                if ((($context["key"] . "") == (($context["value"] ?? null) . ""))) {
                    yield " selected";
                }
                yield ">";
                yield $context["option"];
                yield "</option>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['key'], $context['option'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 14
            yield "      </select>
    ";
        } elseif ((        // line 15
($context["type"] ?? null) == "multiselect")) {
            // line 16
            yield "      <input type=\"hidden\" name=\"";
            yield ($context["name"] ?? null);
            yield "\" value=\"\"/>
      <div id=\"";
            // line 17
            yield ($context["id"] ?? null);
            yield "\" class=\"form-control p-0\" style=\"height: 150px; overflow: auto;\">
        <table class=\"table table-sm table-borderless table-striped mb-0\">
          <tbody>
            ";
            // line 20
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["options"] ?? null));
            $context['_iterated'] = false;
            foreach ($context['_seq'] as $context["key"] => $context["option"]) {
                // line 21
                yield "              <tr>
                <td>
                  <div class=\"form-check mb-0\">
                    <input type=\"checkbox\" name=\"";
                // line 24
                yield ($context["name"] ?? null);
                yield "[]\" value=\"";
                yield $context["key"];
                yield "\" id=\"";
                yield ($context["id"] ?? null);
                yield "-";
                yield $context["key"];
                yield "\" class=\"form-check-input\"";
                if (CoreExtension::inFilter(($context["key"] . ""), Twig\Extension\CoreExtension::map($this->env, ($context["value"] ?? null), function ($__v__) use ($context, $macros) { $context["v"] = $__v__; return (($context["v"] ?? null) . ""); }))) {
                    yield " checked";
                }
                yield "/>
                    <label for=\"";
                // line 25
                yield ($context["id"] ?? null);
                yield "-";
                yield $context["key"];
                yield "\" class=\"form-check-label\">";
                yield $context["option"];
                yield "</label>
                  </div>
                </td>
              </tr>
            ";
                $context['_iterated'] = true;
            }
            if (!$context['_iterated']) {
                // line 30
                yield "              <tr><td class=\"text-muted\">";
                yield ($context["text_none"] ?? null);
                yield "</td></tr>
            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['key'], $context['option'], $context['_parent'], $context['_iterated']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 32
            yield "          </tbody>
        </table>
      </div>
    ";
        } elseif ((        // line 35
($context["type"] ?? null) == "textarea")) {
            // line 36
            yield "      <textarea name=\"";
            yield ($context["name"] ?? null);
            yield "\" rows=\"4\" id=\"";
            yield ($context["id"] ?? null);
            yield "\" class=\"form-control\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["value"] ?? null));
            yield "</textarea>
    ";
        } elseif ((        // line 37
($context["type"] ?? null) == "number")) {
            // line 38
            yield "      <input type=\"number\" name=\"";
            yield ($context["name"] ?? null);
            yield "\" value=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["value"] ?? null));
            yield "\" id=\"";
            yield ($context["id"] ?? null);
            yield "\" class=\"form-control\"/>
    ";
        } else {
            // line 40
            yield "      <input type=\"text\" name=\"";
            yield ($context["name"] ?? null);
            yield "\" value=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["value"] ?? null));
            yield "\" id=\"";
            yield ($context["id"] ?? null);
            yield "\" class=\"form-control\"/>
    ";
        }
        // line 42
        yield "    ";
        if (($context["help"] ?? null)) {
            yield "<div class=\"form-text\">";
            yield ($context["help"] ?? null);
            yield "</div>";
        }
        // line 43
        yield "  </div>
</div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "extension/admin_tweaks/admin/view/template/module/admin_tweaks_field.twig";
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
        return array (  208 => 43,  201 => 42,  191 => 40,  181 => 38,  179 => 37,  170 => 36,  168 => 35,  163 => 32,  154 => 30,  140 => 25,  126 => 24,  121 => 21,  116 => 20,  110 => 17,  105 => 16,  103 => 15,  100 => 14,  85 => 12,  81 => 11,  74 => 10,  72 => 9,  61 => 7,  57 => 6,  54 => 5,  52 => 4,  45 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<div class=\"row mb-3\">
  <label for=\"{{ id }}\" class=\"col-sm-3 col-form-label\">{{ label }}</label>
  <div class=\"col-sm-9\">
    {% if type == 'switch' %}
      <div class=\"form-check form-switch form-switch-lg\">
        <input type=\"hidden\" name=\"{{ name }}\" value=\"0\"/>
        <input type=\"checkbox\" name=\"{{ name }}\" value=\"1\" id=\"{{ id }}\" class=\"form-check-input\"{% if value %} checked{% endif %}/>
      </div>
    {% elseif type == 'select' %}
      <select name=\"{{ name }}\" id=\"{{ id }}\" class=\"form-select\">
        {% for key, option in options %}
          <option value=\"{{ key }}\"{% if key ~ '' == value ~ '' %} selected{% endif %}>{{ option }}</option>
        {% endfor %}
      </select>
    {% elseif type == 'multiselect' %}
      <input type=\"hidden\" name=\"{{ name }}\" value=\"\"/>
      <div id=\"{{ id }}\" class=\"form-control p-0\" style=\"height: 150px; overflow: auto;\">
        <table class=\"table table-sm table-borderless table-striped mb-0\">
          <tbody>
            {% for key, option in options %}
              <tr>
                <td>
                  <div class=\"form-check mb-0\">
                    <input type=\"checkbox\" name=\"{{ name }}[]\" value=\"{{ key }}\" id=\"{{ id }}-{{ key }}\" class=\"form-check-input\"{% if key ~ '' in value|map(v => v ~ '') %} checked{% endif %}/>
                    <label for=\"{{ id }}-{{ key }}\" class=\"form-check-label\">{{ option }}</label>
                  </div>
                </td>
              </tr>
            {% else %}
              <tr><td class=\"text-muted\">{{ text_none }}</td></tr>
            {% endfor %}
          </tbody>
        </table>
      </div>
    {% elseif type == 'textarea' %}
      <textarea name=\"{{ name }}\" rows=\"4\" id=\"{{ id }}\" class=\"form-control\">{{ value|e }}</textarea>
    {% elseif type == 'number' %}
      <input type=\"number\" name=\"{{ name }}\" value=\"{{ value|e }}\" id=\"{{ id }}\" class=\"form-control\"/>
    {% else %}
      <input type=\"text\" name=\"{{ name }}\" value=\"{{ value|e }}\" id=\"{{ id }}\" class=\"form-control\"/>
    {% endif %}
    {% if help %}<div class=\"form-text\">{{ help }}</div>{% endif %}
  </div>
</div>
", "extension/admin_tweaks/admin/view/template/module/admin_tweaks_field.twig", "D:\\XAMPP\\htdocs\\final-demo\\extension\\admin_tweaks\\admin\\view\\template\\module\\admin_tweaks_field.twig");
    }
}
