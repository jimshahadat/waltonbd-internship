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

/* extension/waltonbd_eta/admin/view/template/eta/user_restricted_field.twig */
class __TwigTemplate_4f018164625708da19b401e905f883bd extends Template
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
        yield "<div id=\"tab-eta-access\" class=\"tab-pane\">
  <div class=\"alert alert-info\">";
        // line 2
        yield ($context["text_restricted_intro"] ?? null);
        yield "</div>

  <div class=\"row mb-3\">
    <label class=\"col-sm-2 col-form-label\">";
        // line 5
        yield ($context["entry_restricted"] ?? null);
        yield "</label>
    <div class=\"col-sm-10\">
      ";
        // line 7
        if (($context["categories"] ?? null)) {
            // line 8
            yield "        <div class=\"border rounded p-3\">
          ";
            // line 9
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["categories"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["c"]) {
                // line 10
                yield "            <div class=\"form-check\">
              <input type=\"checkbox\" name=\"restricted_category[]\" value=\"";
                // line 11
                yield CoreExtension::getAttribute($this->env, $this->source, $context["c"], "category_id", [], "any", false, false, false, 11);
                yield "\" id=\"input-eta-access-";
                yield CoreExtension::getAttribute($this->env, $this->source, $context["c"], "category_id", [], "any", false, false, false, 11);
                yield "\" class=\"form-check-input\"";
                if (CoreExtension::getAttribute($this->env, $this->source, $context["c"], "checked", [], "any", false, false, false, 11)) {
                    yield " checked";
                }
                yield "/>
              <label for=\"input-eta-access-";
                // line 12
                yield CoreExtension::getAttribute($this->env, $this->source, $context["c"], "category_id", [], "any", false, false, false, 12);
                yield "\" class=\"form-check-label\">";
                yield CoreExtension::getAttribute($this->env, $this->source, $context["c"], "name", [], "any", false, false, false, 12);
                yield "</label>
            </div>
          ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['c'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 15
            yield "        </div>
      ";
        } else {
            // line 17
            yield "        <div class=\"text-muted\">";
            yield ($context["text_no_restricted"] ?? null);
            yield "</div>
      ";
        }
        // line 19
        yield "    </div>
  </div>
</div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "extension/waltonbd_eta/admin/view/template/eta/user_restricted_field.twig";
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
        return array (  99 => 19,  93 => 17,  89 => 15,  78 => 12,  68 => 11,  65 => 10,  61 => 9,  58 => 8,  56 => 7,  51 => 5,  45 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<div id=\"tab-eta-access\" class=\"tab-pane\">
  <div class=\"alert alert-info\">{{ text_restricted_intro }}</div>

  <div class=\"row mb-3\">
    <label class=\"col-sm-2 col-form-label\">{{ entry_restricted }}</label>
    <div class=\"col-sm-10\">
      {% if categories %}
        <div class=\"border rounded p-3\">
          {% for c in categories %}
            <div class=\"form-check\">
              <input type=\"checkbox\" name=\"restricted_category[]\" value=\"{{ c.category_id }}\" id=\"input-eta-access-{{ c.category_id }}\" class=\"form-check-input\"{% if c.checked %} checked{% endif %}/>
              <label for=\"input-eta-access-{{ c.category_id }}\" class=\"form-check-label\">{{ c.name }}</label>
            </div>
          {% endfor %}
        </div>
      {% else %}
        <div class=\"text-muted\">{{ text_no_restricted }}</div>
      {% endif %}
    </div>
  </div>
</div>
", "extension/waltonbd_eta/admin/view/template/eta/user_restricted_field.twig", "D:\\XAMPP\\htdocs\\final-demo\\extension\\waltonbd_eta\\admin\\view\\template\\eta\\user_restricted_field.twig");
    }
}
