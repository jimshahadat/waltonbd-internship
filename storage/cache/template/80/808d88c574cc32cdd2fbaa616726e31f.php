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

/* wadmin/view/template/catalog/attribute_group_form.twig */
class __TwigTemplate_e28abad59107623f2492c26831f44510 extends Template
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
        <button type=\"submit\" form=\"form-attribute-group\" data-bs-toggle=\"tooltip\" title=\"";
        // line 6
        yield ($context["button_save"] ?? null);
        yield "\" class=\"btn btn-primary\"><i class=\"fa-solid fa-floppy-disk\"></i></button>
        <a href=\"";
        // line 7
        yield ($context["back"] ?? null);
        yield "\" data-bs-toggle=\"tooltip\" title=\"";
        yield ($context["button_back"] ?? null);
        yield "\" class=\"btn btn-light\"><i class=\"fa-solid fa-reply\"></i></a>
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
    <div class=\"card\">
      <div class=\"card-header\"><i class=\"fa-solid fa-pencil\"></i> ";
        // line 19
        yield ($context["text_form"] ?? null);
        yield "</div>
      <div class=\"card-body\">
        <form id=\"form-attribute-group\" action=\"";
        // line 21
        yield ($context["save"] ?? null);
        yield "\" method=\"post\" data-oc-toggle=\"ajax\">
          <div class=\"row mb-3 required\">
            <label class=\"col-sm-2 col-form-label\">";
        // line 23
        yield ($context["entry_name"] ?? null);
        yield "</label>
            <div class=\"col-sm-10\">
              ";
        // line 25
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["languages"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["language"]) {
            // line 26
            yield "                <div class=\"input-group\">
                  <div class=\"input-group-text\"><img src=\"";
            // line 27
            yield CoreExtension::getAttribute($this->env, $this->source, $context["language"], "image", [], "any", false, false, false, 27);
            yield "\" title=\"";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["language"], "name", [], "any", false, false, false, 27);
            yield "\"/></div>
                  <input type=\"text\" name=\"attribute_group_description[";
            // line 28
            yield CoreExtension::getAttribute($this->env, $this->source, $context["language"], "language_id", [], "any", false, false, false, 28);
            yield "][name]\" value=\"";
            yield (((($_v0 = ($context["attribute_group_description"] ?? null)) && is_array($_v0) || $_v0 instanceof ArrayAccess ? ($_v0[CoreExtension::getAttribute($this->env, $this->source, $context["language"], "language_id", [], "any", false, false, false, 28)] ?? null) : null)) ? (CoreExtension::getAttribute($this->env, $this->source, (($_v1 = ($context["attribute_group_description"] ?? null)) && is_array($_v1) || $_v1 instanceof ArrayAccess ? ($_v1[CoreExtension::getAttribute($this->env, $this->source, $context["language"], "language_id", [], "any", false, false, false, 28)] ?? null) : null), "name", [], "any", false, false, false, 28)) : (""));
            yield "\" placeholder=\"";
            yield ($context["entry_name"] ?? null);
            yield "\" id=\"input-name-";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["language"], "language_id", [], "any", false, false, false, 28);
            yield "\" class=\"form-control\"/>
                </div>
                <div id=\"error-name-";
            // line 30
            yield CoreExtension::getAttribute($this->env, $this->source, $context["language"], "language_id", [], "any", false, false, false, 30);
            yield "\" class=\"invalid-feedback\"></div><div class=\"at-suggest small mt-1\" data-language-id=\"";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["language"], "language_id", [], "any", false, false, false, 30);
            yield "\"></div>
              ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['language'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 32
        yield "            </div>
          </div>
          <div class=\"row mb-3\">
            <label for=\"input-sort-order\" class=\"col-sm-2 col-form-label\">";
        // line 35
        yield ($context["entry_sort_order"] ?? null);
        yield "</label>
            <div class=\"col-sm-10\">
              <input type=\"number\" name=\"sort_order\" value=\"";
        // line 37
        yield ($context["sort_order"] ?? null);
        yield "\" placeholder=\"";
        yield ($context["entry_sort_order"] ?? null);
        yield "\" id=\"input-sort-order\" class=\"form-control\"/>
            </div>
          </div>
          <input type=\"hidden\" name=\"attribute_group_id\" value=\"";
        // line 40
        yield ($context["attribute_group_id"] ?? null);
        yield "\" id=\"input-attribute-group-id\"/>
        </form>
      </div>
    </div>
  </div>
</div>
<script type=\"text/javascript\"><!--
(function() {
    var type = 'group';
    var timer;

    function currentId() {
        return \$(type == 'group' ? '#input-attribute-group-id' : '#input-attribute-id').val() || 0;
    }

    function lookup(input) {
        // input-name-<language_id> -> its own suggestion box
        var box = \$('.at-suggest[data-language-id=\"' + input.id.replace('input-name-', '') + '\"]');

        var name = \$.trim(\$(input).val());

        if (name.length < 2) {
            box.html('');

            return;
        }

        var url = '";
        // line 67
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["at_attribute_rules"] ?? null), "suggest_url", [], "any", false, false, false, 67);
        yield "'.replaceAll('&amp;', '&')
            + '&name=' + encodeURIComponent(name)
            + '&language_id=' + box.attr('data-language-id')
            + '&exclude_id=' + currentId();

        if (type == 'attribute') {
            var group_id = parseInt(\$('#input-attribute-group').val() || 0, 10);

            if (!group_id) {
                box.html('<span class=\"text-muted\">";
        // line 76
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["at_attribute_rules"] ?? null), "text_no_group", [], "any", false, false, false, 76);
        yield "</span>');

                return;
            }

            url += '&attribute_group_id=' + group_id;
        }

        \$.getJSON(url, function(json) {
            if (!json.length) {
                box.html('');

                return;
            }

            var html = '<span class=\"text-muted\">";
        // line 91
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["at_attribute_rules"] ?? null), "text_similar", [], "any", false, false, false, 91);
        yield "</span> ';

            \$.each(json, function(i, item) {
                var label = \$('<span/>').text(item.name).html();

                html += '<a href=\"' + item.edit + '\" target=\"_blank\" class=\"badge text-decoration-none me-1 ' + (item.duplicate ? 'bg-danger' : 'bg-light text-dark border') + '\">' + label + (item.duplicate ? ' (";
        // line 96
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["at_attribute_rules"] ?? null), "text_exists", [], "any", false, false, false, 96);
        yield ")' : '') + '</a>';
            });

            box.html(html);
        });
    }

    \$('input[id^=\"input-name-\"]').on('input', function() {
        var input = this;

        clearTimeout(timer);

        timer = setTimeout(function() {
            lookup(input);
        }, 300);
    });

    if (type == 'attribute') {
        \$('#input-attribute-group').on('change', function() {
            \$('input[id^=\"input-name-\"]').each(function() {
                lookup(this);
            });
        });
    }
})();
//--></script>";
        // line 121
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
        return "wadmin/view/template/catalog/attribute_group_form.twig";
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
        return array (  252 => 121,  224 => 96,  216 => 91,  198 => 76,  186 => 67,  156 => 40,  148 => 37,  143 => 35,  138 => 32,  128 => 30,  117 => 28,  111 => 27,  108 => 26,  104 => 25,  99 => 23,  94 => 21,  89 => 19,  82 => 14,  71 => 12,  67 => 11,  62 => 9,  55 => 7,  51 => 6,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{{ header }}{{ column_left }}
<div id=\"content\">
  <div class=\"page-header\">
    <div class=\"container-fluid\">
      <div class=\"float-end\">
        <button type=\"submit\" form=\"form-attribute-group\" data-bs-toggle=\"tooltip\" title=\"{{ button_save }}\" class=\"btn btn-primary\"><i class=\"fa-solid fa-floppy-disk\"></i></button>
        <a href=\"{{ back }}\" data-bs-toggle=\"tooltip\" title=\"{{ button_back }}\" class=\"btn btn-light\"><i class=\"fa-solid fa-reply\"></i></a>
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
    <div class=\"card\">
      <div class=\"card-header\"><i class=\"fa-solid fa-pencil\"></i> {{ text_form }}</div>
      <div class=\"card-body\">
        <form id=\"form-attribute-group\" action=\"{{ save }}\" method=\"post\" data-oc-toggle=\"ajax\">
          <div class=\"row mb-3 required\">
            <label class=\"col-sm-2 col-form-label\">{{ entry_name }}</label>
            <div class=\"col-sm-10\">
              {% for language in languages %}
                <div class=\"input-group\">
                  <div class=\"input-group-text\"><img src=\"{{ language.image }}\" title=\"{{ language.name }}\"/></div>
                  <input type=\"text\" name=\"attribute_group_description[{{ language.language_id }}][name]\" value=\"{{ attribute_group_description[language.language_id] ? attribute_group_description[language.language_id].name }}\" placeholder=\"{{ entry_name }}\" id=\"input-name-{{ language.language_id }}\" class=\"form-control\"/>
                </div>
                <div id=\"error-name-{{ language.language_id }}\" class=\"invalid-feedback\"></div><div class=\"at-suggest small mt-1\" data-language-id=\"{{ language.language_id }}\"></div>
              {% endfor %}
            </div>
          </div>
          <div class=\"row mb-3\">
            <label for=\"input-sort-order\" class=\"col-sm-2 col-form-label\">{{ entry_sort_order }}</label>
            <div class=\"col-sm-10\">
              <input type=\"number\" name=\"sort_order\" value=\"{{ sort_order }}\" placeholder=\"{{ entry_sort_order }}\" id=\"input-sort-order\" class=\"form-control\"/>
            </div>
          </div>
          <input type=\"hidden\" name=\"attribute_group_id\" value=\"{{ attribute_group_id }}\" id=\"input-attribute-group-id\"/>
        </form>
      </div>
    </div>
  </div>
</div>
<script type=\"text/javascript\"><!--
(function() {
    var type = 'group';
    var timer;

    function currentId() {
        return \$(type == 'group' ? '#input-attribute-group-id' : '#input-attribute-id').val() || 0;
    }

    function lookup(input) {
        // input-name-<language_id> -> its own suggestion box
        var box = \$('.at-suggest[data-language-id=\"' + input.id.replace('input-name-', '') + '\"]');

        var name = \$.trim(\$(input).val());

        if (name.length < 2) {
            box.html('');

            return;
        }

        var url = '{{ at_attribute_rules.suggest_url }}'.replaceAll('&amp;', '&')
            + '&name=' + encodeURIComponent(name)
            + '&language_id=' + box.attr('data-language-id')
            + '&exclude_id=' + currentId();

        if (type == 'attribute') {
            var group_id = parseInt(\$('#input-attribute-group').val() || 0, 10);

            if (!group_id) {
                box.html('<span class=\"text-muted\">{{ at_attribute_rules.text_no_group }}</span>');

                return;
            }

            url += '&attribute_group_id=' + group_id;
        }

        \$.getJSON(url, function(json) {
            if (!json.length) {
                box.html('');

                return;
            }

            var html = '<span class=\"text-muted\">{{ at_attribute_rules.text_similar }}</span> ';

            \$.each(json, function(i, item) {
                var label = \$('<span/>').text(item.name).html();

                html += '<a href=\"' + item.edit + '\" target=\"_blank\" class=\"badge text-decoration-none me-1 ' + (item.duplicate ? 'bg-danger' : 'bg-light text-dark border') + '\">' + label + (item.duplicate ? ' ({{ at_attribute_rules.text_exists }})' : '') + '</a>';
            });

            box.html(html);
        });
    }

    \$('input[id^=\"input-name-\"]').on('input', function() {
        var input = this;

        clearTimeout(timer);

        timer = setTimeout(function() {
            lookup(input);
        }, 300);
    });

    if (type == 'attribute') {
        \$('#input-attribute-group').on('change', function() {
            \$('input[id^=\"input-name-\"]').each(function() {
                lookup(this);
            });
        });
    }
})();
//--></script>{{ footer }}
", "wadmin/view/template/catalog/attribute_group_form.twig", "");
    }
}
