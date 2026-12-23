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

/* wadmin/view/template/catalog/attribute_group.twig */
class __TwigTemplate_5d050ef22064b11759d1eedcbdbe3b41 extends Template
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
        <button type=\"submit\" formaction=\"";
        // line 7
        yield ($context["delete"] ?? null);
        yield "\" form=\"form-attribute-group\" data-bs-toggle=\"tooltip\" title=\"";
        yield ($context["button_delete"] ?? null);
        yield "\" onclick=\"return confirm('";
        yield ($context["text_confirm"] ?? null);
        yield "');\" class=\"btn btn-danger\"><i class=\"fa-regular fa-trash-can\"></i></button></div>
      <h1>";
        // line 8
        yield ($context["heading_title"] ?? null);
        yield "</h1>
      <ol class=\"breadcrumb\">
        ";
        // line 10
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["breadcrumbs"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["breadcrumb"]) {
            // line 11
            yield "          <li class=\"breadcrumb-item\"><a href=\"";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["breadcrumb"], "href", [], "any", false, false, false, 11);
            yield "\">";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["breadcrumb"], "text", [], "any", false, false, false, 11);
            yield "</a></li>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['breadcrumb'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 13
        yield "      </ol>
    </div>
  </div>
  <div class=\"container-fluid\">
    <div class=\"row\"><div id=\"at-filter-attribute_group\" class=\"col-lg-3 col-md-12 order-lg-last d-none d-lg-block mb-3\"><div class=\"card\"><div class=\"card-header\"><i class=\"fa-solid fa-filter\"></i> ";
        // line 17
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["at_attribute_filter"] ?? null), "text_filter", [], "any", false, false, false, 17);
        yield "</div><div class=\"card-body\"><form id=\"at-form-filter\"><div class=\"mb-3\"><label for=\"at-input-filter-name\" class=\"form-label\">";
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["at_attribute_filter"] ?? null), "entry_name", [], "any", false, false, false, 17);
        yield "</label><input type=\"text\" name=\"filter_name\" value=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["at_attribute_filter"] ?? null), "filter_name", [], "any", false, false, false, 17));
        yield "\" placeholder=\"";
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["at_attribute_filter"] ?? null), "entry_name", [], "any", false, false, false, 17);
        yield "\" id=\"at-input-filter-name\" class=\"form-control\" autocomplete=\"off\"/></div><div class=\"text-end\"><button type=\"button\" id=\"at-button-filter\" class=\"btn btn-light\"><i class=\"fa-solid fa-filter\"></i> ";
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["at_attribute_filter"] ?? null), "button_filter", [], "any", false, false, false, 17);
        yield "</button> <button type=\"reset\" data-bs-toggle=\"tooltip\" title=\"";
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["at_attribute_filter"] ?? null), "button_reset", [], "any", false, false, false, 17);
        yield "\" class=\"btn btn-outline-secondary\"><i class=\"fa-solid fa-filter-circle-xmark\"></i></button></div></form></div></div></div><div class=\"col col-lg-9 col-md-12\"><div class=\"card\">
      <div class=\"card-header\"><i class=\"fa-solid fa-list\"></i> ";
        // line 18
        yield ($context["text_list"] ?? null);
        yield "</div>
      <div id=\"attribute-group\" class=\"card-body\">";
        // line 19
        yield ($context["list"] ?? null);
        yield "</div>
    </div></div></div>
  </div>
</div>
<script type=\"text/javascript\"><!--
\$('#attribute-group').on('click', 'thead a, .pagination a', function(e) {
    e.preventDefault();
\t
    \$('#attribute-group').load(this.href);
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
        // line 42
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["at_attribute_filter"] ?? null), "page_url", [], "any", false, false, false, 42);
        yield "' + url);

    \$('#attribute-group').load('";
        // line 44
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["at_attribute_filter"] ?? null), "list_url", [], "any", false, false, false, 44);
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
        // line 60
        yield ($context["footer"] ?? null);
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "wadmin/view/template/catalog/attribute_group.twig";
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
        return array (  159 => 60,  140 => 44,  135 => 42,  109 => 19,  105 => 18,  91 => 17,  85 => 13,  74 => 11,  70 => 10,  65 => 8,  57 => 7,  51 => 6,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{{ header }}{{ column_left }}
<div id=\"content\">
  <div class=\"page-header\">
    <div class=\"container-fluid\">
      <div class=\"float-end\">
        <a href=\"{{ add }}\" data-bs-toggle=\"tooltip\" title=\"{{ button_add }}\" class=\"btn btn-primary\"><i class=\"fa-solid fa-plus\"></i></a>
        <button type=\"submit\" formaction=\"{{ delete }}\" form=\"form-attribute-group\" data-bs-toggle=\"tooltip\" title=\"{{ button_delete }}\" onclick=\"return confirm('{{ text_confirm }}');\" class=\"btn btn-danger\"><i class=\"fa-regular fa-trash-can\"></i></button></div>
      <h1>{{ heading_title }}</h1>
      <ol class=\"breadcrumb\">
        {% for breadcrumb in breadcrumbs %}
          <li class=\"breadcrumb-item\"><a href=\"{{ breadcrumb.href }}\">{{ breadcrumb.text }}</a></li>
        {% endfor %}
      </ol>
    </div>
  </div>
  <div class=\"container-fluid\">
    <div class=\"row\"><div id=\"at-filter-attribute_group\" class=\"col-lg-3 col-md-12 order-lg-last d-none d-lg-block mb-3\"><div class=\"card\"><div class=\"card-header\"><i class=\"fa-solid fa-filter\"></i> {{ at_attribute_filter.text_filter }}</div><div class=\"card-body\"><form id=\"at-form-filter\"><div class=\"mb-3\"><label for=\"at-input-filter-name\" class=\"form-label\">{{ at_attribute_filter.entry_name }}</label><input type=\"text\" name=\"filter_name\" value=\"{{ at_attribute_filter.filter_name|e }}\" placeholder=\"{{ at_attribute_filter.entry_name }}\" id=\"at-input-filter-name\" class=\"form-control\" autocomplete=\"off\"/></div><div class=\"text-end\"><button type=\"button\" id=\"at-button-filter\" class=\"btn btn-light\"><i class=\"fa-solid fa-filter\"></i> {{ at_attribute_filter.button_filter }}</button> <button type=\"reset\" data-bs-toggle=\"tooltip\" title=\"{{ at_attribute_filter.button_reset }}\" class=\"btn btn-outline-secondary\"><i class=\"fa-solid fa-filter-circle-xmark\"></i></button></div></form></div></div></div><div class=\"col col-lg-9 col-md-12\"><div class=\"card\">
      <div class=\"card-header\"><i class=\"fa-solid fa-list\"></i> {{ text_list }}</div>
      <div id=\"attribute-group\" class=\"card-body\">{{ list }}</div>
    </div></div></div>
  </div>
</div>
<script type=\"text/javascript\"><!--
\$('#attribute-group').on('click', 'thead a, .pagination a', function(e) {
    e.preventDefault();
\t
    \$('#attribute-group').load(this.href);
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

    \$('#attribute-group').load('{{ at_attribute_filter.list_url }}' + url);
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
//--></script>{{ footer }}", "wadmin/view/template/catalog/attribute_group.twig", "");
    }
}
