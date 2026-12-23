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

/* wadmin/view/template/catalog/attribute.twig */
class __TwigTemplate_7ec62f8aa3c3f7f94571dd02358201a313b9a5ca01e750dd5cd234644951c26b extends Template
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
        yield ($context["header"] ?? null);
        yield ($context["column_left"] ?? null);
        yield "
<div id=\"content\">
  <div class=\"page-header\">
    <div class=\"container-fluid\">
      <div class=\"float-end\">
        <a href=\"";
        // line 6
        yield ($context["add"] ?? null);
        yield "\" data-bs-toggle=\"tooltip\" title=\"";
        yield ($context["button_add"] ?? null);
        yield "\" class=\"btn btn-primary\"><i class=\"fa-solid fa-plus\"></i></a>
        <button type=\"submit\" form=\"form-attribute\" formaction=\"";
        // line 7
        yield ($context["delete"] ?? null);
        yield "\" data-bs-toggle=\"tooltip\" title=\"";
        yield ($context["button_delete"] ?? null);
        yield "\" onclick=\"return confirm('";
        yield ($context["text_confirm"] ?? null);
        yield "');\" class=\"btn btn-danger\"><i class=\"fa-regular fa-trash-can\"></i></button>
      </div>
      <h1>";
        // line 9
        yield ($context["heading_title"] ?? null);
        yield "</h1>
      <ol class=\"breadcrumb\">
        ";
        // line 11
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["breadcrumbs"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["breadcrumb"]) {
            // line 12
            yield "          <li class=\"breadcrumb-item\"><a href=\"";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["breadcrumb"], "href", [], "any", false, false, false, 12);
            yield "\">";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["breadcrumb"], "text", [], "any", false, false, false, 12);
            yield "</a></li>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['breadcrumb'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 14
        yield "      </ol>
    </div>
  </div>
  <div class=\"container-fluid\">
    <div class=\"row\"><div id=\"at-filter-attribute\" class=\"col-lg-3 col-md-12 order-lg-last d-none d-lg-block mb-3\"><div class=\"card\"><div class=\"card-header\"><i class=\"fa-solid fa-filter\"></i> ";
        // line 18
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["at_attribute_filter"] ?? null), "text_filter", [], "any", false, false, false, 18);
        yield "</div><div class=\"card-body\"><form id=\"at-form-filter\"><div class=\"mb-3\"><label for=\"at-input-filter-name\" class=\"form-label\">";
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["at_attribute_filter"] ?? null), "entry_name", [], "any", false, false, false, 18);
        yield "</label><input type=\"text\" name=\"filter_name\" value=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["at_attribute_filter"] ?? null), "filter_name", [], "any", false, false, false, 18));
        yield "\" placeholder=\"";
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["at_attribute_filter"] ?? null), "entry_name", [], "any", false, false, false, 18);
        yield "\" id=\"at-input-filter-name\" class=\"form-control\" autocomplete=\"off\"/></div><div class=\"mb-3\"><label for=\"at-input-filter-group\" class=\"form-label\">";
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["at_attribute_filter"] ?? null), "entry_attribute_group", [], "any", false, false, false, 18);
        yield "</label><select name=\"filter_attribute_group_id\" id=\"at-input-filter-group\" class=\"form-select\"><option value=\"\">";
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["at_attribute_filter"] ?? null), "text_all", [], "any", false, false, false, 18);
        yield "</option>";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["at_attribute_filter"] ?? null), "attribute_groups", [], "any", false, false, false, 18));
        foreach ($context['_seq'] as $context["_key"] => $context["group"]) {
            yield "<option value=\"";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["group"], "attribute_group_id", [], "any", false, false, false, 18);
            yield "\"";
            if (((CoreExtension::getAttribute($this->env, $this->source, $context["group"], "attribute_group_id", [], "any", false, false, false, 18) . "") == (CoreExtension::getAttribute($this->env, $this->source, ($context["at_attribute_filter"] ?? null), "filter_attribute_group_id", [], "any", false, false, false, 18) . ""))) {
                yield " selected";
            }
            yield ">";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["group"], "name", [], "any", false, false, false, 18);
            yield "</option>";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['group'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        yield "</select></div><div class=\"text-end\"><button type=\"button\" id=\"at-button-filter\" class=\"btn btn-light\"><i class=\"fa-solid fa-filter\"></i> ";
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["at_attribute_filter"] ?? null), "button_filter", [], "any", false, false, false, 18);
        yield "</button> <button type=\"reset\" data-bs-toggle=\"tooltip\" title=\"";
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["at_attribute_filter"] ?? null), "button_reset", [], "any", false, false, false, 18);
        yield "\" class=\"btn btn-outline-secondary\"><i class=\"fa-solid fa-filter-circle-xmark\"></i></button></div></form></div></div></div><div class=\"col col-lg-9 col-md-12\"><div class=\"card\">
      <div class=\"card-header\"><i class=\"fa-solid fa-list\"></i> ";
        // line 19
        yield ($context["text_list"] ?? null);
        yield "</div>
      <div id=\"attribute\" class=\"card-body\">";
        // line 20
        yield ($context["list"] ?? null);
        yield "</div>
    </div></div></div>
  </div>
</div>
<script type=\"text/javascript\"><!--
\$('#attribute').on('click', 'thead a, .pagination a', function(e) {
    e.preventDefault();

    \$('#attribute').load(this.href);
});
//--></script>
<script type=\"text/javascript\"><!--
\$('#at-button-filter').on('click', function() {
    var url = '';

    \$('#at-form-filter').find('input[name], select[name]').each(function() {
        var value = \$.trim(\$(this).val() || '');

        if (value !== '') {
            url += '&' + \$(this).attr('name') + '=' + encodeURIComponent(value);
        }
    });

    window.history.pushState({}, null, '";
        // line 43
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["at_attribute_filter"] ?? null), "page_url", [], "any", false, false, false, 43);
        yield "' + url);

    \$('#attribute').load('";
        // line 45
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["at_attribute_filter"] ?? null), "list_url", [], "any", false, false, false, 45);
        yield "' + url);
});

\$('#at-form-filter').on('submit', function(e) {
    e.preventDefault();

    \$('#at-button-filter').trigger('click');
});

\$('#at-form-filter').on('reset', function() {
    setTimeout(function() {
        \$('#at-input-filter-name').val('');
        \$('#at-input-filter-group').val('');
        \$('#at-button-filter').trigger('click');
    }, 10);
});
//--></script>";
        // line 61
        yield ($context["footer"] ?? null);
        yield "
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "wadmin/view/template/catalog/attribute.twig";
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
        return array (  181 => 61,  162 => 45,  157 => 43,  131 => 20,  127 => 19,  92 => 18,  86 => 14,  75 => 12,  71 => 11,  66 => 9,  57 => 7,  51 => 6,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{{ header }}{{ column_left }}
<div id=\"content\">
  <div class=\"page-header\">
    <div class=\"container-fluid\">
      <div class=\"float-end\">
        <a href=\"{{ add }}\" data-bs-toggle=\"tooltip\" title=\"{{ button_add }}\" class=\"btn btn-primary\"><i class=\"fa-solid fa-plus\"></i></a>
        <button type=\"submit\" form=\"form-attribute\" formaction=\"{{ delete }}\" data-bs-toggle=\"tooltip\" title=\"{{ button_delete }}\" onclick=\"return confirm('{{ text_confirm }}');\" class=\"btn btn-danger\"><i class=\"fa-regular fa-trash-can\"></i></button>
      </div>
      <h1>{{ heading_title }}</h1>
      <ol class=\"breadcrumb\">
        {% for breadcrumb in breadcrumbs %}
          <li class=\"breadcrumb-item\"><a href=\"{{ breadcrumb.href }}\">{{ breadcrumb.text }}</a></li>
        {% endfor %}
      </ol>
    </div>
  </div>
  <div class=\"container-fluid\">
    <div class=\"row\"><div id=\"at-filter-attribute\" class=\"col-lg-3 col-md-12 order-lg-last d-none d-lg-block mb-3\"><div class=\"card\"><div class=\"card-header\"><i class=\"fa-solid fa-filter\"></i> {{ at_attribute_filter.text_filter }}</div><div class=\"card-body\"><form id=\"at-form-filter\"><div class=\"mb-3\"><label for=\"at-input-filter-name\" class=\"form-label\">{{ at_attribute_filter.entry_name }}</label><input type=\"text\" name=\"filter_name\" value=\"{{ at_attribute_filter.filter_name|e }}\" placeholder=\"{{ at_attribute_filter.entry_name }}\" id=\"at-input-filter-name\" class=\"form-control\" autocomplete=\"off\"/></div><div class=\"mb-3\"><label for=\"at-input-filter-group\" class=\"form-label\">{{ at_attribute_filter.entry_attribute_group }}</label><select name=\"filter_attribute_group_id\" id=\"at-input-filter-group\" class=\"form-select\"><option value=\"\">{{ at_attribute_filter.text_all }}</option>{% for group in at_attribute_filter.attribute_groups %}<option value=\"{{ group.attribute_group_id }}\"{% if group.attribute_group_id ~ '' == at_attribute_filter.filter_attribute_group_id ~ '' %} selected{% endif %}>{{ group.name }}</option>{% endfor %}</select></div><div class=\"text-end\"><button type=\"button\" id=\"at-button-filter\" class=\"btn btn-light\"><i class=\"fa-solid fa-filter\"></i> {{ at_attribute_filter.button_filter }}</button> <button type=\"reset\" data-bs-toggle=\"tooltip\" title=\"{{ at_attribute_filter.button_reset }}\" class=\"btn btn-outline-secondary\"><i class=\"fa-solid fa-filter-circle-xmark\"></i></button></div></form></div></div></div><div class=\"col col-lg-9 col-md-12\"><div class=\"card\">
      <div class=\"card-header\"><i class=\"fa-solid fa-list\"></i> {{ text_list }}</div>
      <div id=\"attribute\" class=\"card-body\">{{ list }}</div>
    </div></div></div>
  </div>
</div>
<script type=\"text/javascript\"><!--
\$('#attribute').on('click', 'thead a, .pagination a', function(e) {
    e.preventDefault();

    \$('#attribute').load(this.href);
});
//--></script>
<script type=\"text/javascript\"><!--
\$('#at-button-filter').on('click', function() {
    var url = '';

    \$('#at-form-filter').find('input[name], select[name]').each(function() {
        var value = \$.trim(\$(this).val() || '');

        if (value !== '') {
            url += '&' + \$(this).attr('name') + '=' + encodeURIComponent(value);
        }
    });

    window.history.pushState({}, null, '{{ at_attribute_filter.page_url }}' + url);

    \$('#attribute').load('{{ at_attribute_filter.list_url }}' + url);
});

\$('#at-form-filter').on('submit', function(e) {
    e.preventDefault();

    \$('#at-button-filter').trigger('click');
});

\$('#at-form-filter').on('reset', function() {
    setTimeout(function() {
        \$('#at-input-filter-name').val('');
        \$('#at-input-filter-group').val('');
        \$('#at-button-filter').trigger('click');
    }, 10);
});
//--></script>{{ footer }}
", "wadmin/view/template/catalog/attribute.twig", "");
    }
}
