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

/* wadmin/view/template/catalog/attribute_form.twig */
class __TwigTemplate_ed71c4fdb9d9da5ea6b7dfee8d0fb1cf extends Template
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
        <button type=\"submit\" form=\"form-attribute\" data-bs-toggle=\"tooltip\" title=\"";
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
        <form id=\"form-attribute\" action=\"";
        // line 21
        yield ($context["save"] ?? null);
        yield "\" method=\"post\" data-oc-toggle=\"ajax\">
          <div class=\"row mb-3 required\">
            <label for=\"input-attribute-group\" class=\"col-sm-2 col-form-label required\">";
        // line 23
        yield ($context["entry_attribute_group"] ?? null);
        yield "</label>
            <div class=\"col-sm-10\">
              <select name=\"attribute_group_id\" id=\"input-attribute-group\" class=\"form-select\">
                <option value=\"0\">";
        // line 26
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["at_attribute_rules"] ?? null), "text_select_group", [], "any", false, false, false, 26);
        yield "</option>
                ";
        // line 27
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["attribute_groups"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["attribute_group"]) {
            // line 28
            yield "                  <option value=\"";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["attribute_group"], "attribute_group_id", [], "any", false, false, false, 28);
            yield "\"";
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["attribute_group"], "attribute_group_id", [], "any", false, false, false, 28) == ($context["attribute_group_id"] ?? null))) {
                yield " selected";
            }
            yield ">";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["attribute_group"], "name", [], "any", false, false, false, 28);
            yield "</option>
                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['attribute_group'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 30
        yield "              </select>
              <div id=\"error-attribute-group\" class=\"invalid-feedback\"></div><div id=\"at-group-first-hint\" class=\"form-text text-warning\">";
        // line 31
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["at_attribute_rules"] ?? null), "text_group_first", [], "any", false, false, false, 31);
        yield "</div><div id=\"at-group-list\" class=\"small mt-2 d-none\"></div>
            </div>
          </div>
          <div class=\"row mb-3 required\">
            <label class=\"col-sm-2 col-form-label\">";
        // line 35
        yield ($context["entry_name"] ?? null);
        yield "</label>
            <div class=\"col-sm-10\">
              ";
        // line 37
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["languages"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["language"]) {
            // line 38
            yield "                <div class=\"input-group\">
                  <div class=\"input-group-text\"><img src=\"";
            // line 39
            yield CoreExtension::getAttribute($this->env, $this->source, $context["language"], "image", [], "any", false, false, false, 39);
            yield "\" title=\"";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["language"], "name", [], "any", false, false, false, 39);
            yield "\"/></div>
                  <input type=\"text\" name=\"attribute_description[";
            // line 40
            yield CoreExtension::getAttribute($this->env, $this->source, $context["language"], "language_id", [], "any", false, false, false, 40);
            yield "][name]\" value=\"";
            yield (((($_v0 = ($context["attribute_description"] ?? null)) && is_array($_v0) || $_v0 instanceof ArrayAccess ? ($_v0[CoreExtension::getAttribute($this->env, $this->source, $context["language"], "language_id", [], "any", false, false, false, 40)] ?? null) : null)) ? (CoreExtension::getAttribute($this->env, $this->source, (($_v1 = ($context["attribute_description"] ?? null)) && is_array($_v1) || $_v1 instanceof ArrayAccess ? ($_v1[CoreExtension::getAttribute($this->env, $this->source, $context["language"], "language_id", [], "any", false, false, false, 40)] ?? null) : null), "name", [], "any", false, false, false, 40)) : (""));
            yield "\" id=\"input-name-";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["language"], "language_id", [], "any", false, false, false, 40);
            yield "\" placeholder=\"";
            yield ($context["entry_name"] ?? null);
            yield "\" class=\"form-control\"/>
                </div>
                <div id=\"error-name-";
            // line 42
            yield CoreExtension::getAttribute($this->env, $this->source, $context["language"], "language_id", [], "any", false, false, false, 42);
            yield "\" class=\"invalid-feedback\"></div><div class=\"at-suggest small mt-1\" data-language-id=\"";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["language"], "language_id", [], "any", false, false, false, 42);
            yield "\"></div>
              ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['language'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 44
        yield "            </div>
          </div>
          <div class=\"row mb-3\">
            <label for=\"input-sort-order\" class=\"col-sm-2 col-form-label\">";
        // line 47
        yield ($context["entry_sort_order"] ?? null);
        yield "</label>
            <div class=\"col-sm-10\">
              <input type=\"number\" name=\"sort_order\" value=\"";
        // line 49
        yield ($context["sort_order"] ?? null);
        yield "\" placeholder=\"";
        yield ($context["entry_sort_order"] ?? null);
        yield "\" id=\"input-sort-order\" class=\"form-control\"/>
            </div>
          </div>
          <input type=\"hidden\" name=\"attribute_id\" value=\"";
        // line 52
        yield ($context["attribute_id"] ?? null);
        yield "\" id=\"input-attribute-id\"/>
        </form>
      </div>
    </div>
  </div>
</div>
<script type=\"text/javascript\"><!--
(function() {
    var type = 'attribute';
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
        // line 79
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["at_attribute_rules"] ?? null), "suggest_url", [], "any", false, false, false, 79);
        yield "'.replaceAll('&amp;', '&')
            + '&name=' + encodeURIComponent(name)
            + '&language_id=' + box.attr('data-language-id')
            + '&exclude_id=' + currentId();

        if (type == 'attribute') {
            var group_id = parseInt(\$('#input-attribute-group').val() || 0, 10);

            if (!group_id) {
                box.html('<span class=\"text-muted\">";
        // line 88
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["at_attribute_rules"] ?? null), "text_no_group", [], "any", false, false, false, 88);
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
        // line 103
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["at_attribute_rules"] ?? null), "text_similar", [], "any", false, false, false, 103);
        yield "</span> ';

            \$.each(json, function(i, item) {
                var label = \$('<span/>').text(item.name).html();

                html += '<a href=\"' + item.edit + '\" target=\"_blank\" class=\"badge text-decoration-none me-1 ' + (item.duplicate ? 'bg-danger' : 'bg-light text-dark border') + '\">' + label + (item.duplicate ? ' (";
        // line 108
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["at_attribute_rules"] ?? null), "text_exists", [], "any", false, false, false, 108);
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
//--></script><script type=\"text/javascript\"><!--
(function() {
    var group = \$('#input-attribute-group');

    function toggleNames(focus) {
        var empty = !parseInt(group.val() || 0, 10);

        \$('input[id^=\"input-name-\"]').prop('readonly', empty).toggleClass('bg-light', empty);
        \$('#at-group-first-hint').toggleClass('d-none', !empty);

        if (!empty && focus) {
            \$('input[id^=\"input-name-\"]').first().trigger('focus');
        }
    }

    group.on('change', function() {
        toggleNames(true);
    });

    toggleNames(false);
})();
//--></script><script type=\"text/javascript\"><!--
(function() {
    var group = \$('#input-attribute-group');
    var box = \$('#at-group-list');
    var request;

    function esc(text) {
        return \$('<span/>').text(text).html();
    }

    function load() {
        var group_id = parseInt(group.val() || 0, 10);

        if (request) {
            request.abort();
        }

        if (!group_id) {
            box.addClass('d-none').html('');

            return;
        }

        request = \$.getJSON('";
        // line 177
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["at_attribute_rules"] ?? null), "group_list_url", [], "any", false, false, false, 177);
        yield "'.replaceAll('&amp;', '&') + '&attribute_group_id=' + group_id + '&attribute_id=' + (\$('#input-attribute-id').val() || 0), function(json) {
            var html = '<div class=\"text-muted mb-1\">' + esc('";
        // line 178
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["at_attribute_rules"] ?? null), "text_group_list", [], "any", false, false, false, 178), "js");
        yield "'.replace('%s', json.total)) + '</div>';

            if (!json.total) {
                html += '<div class=\"text-muted fst-italic\">";
        // line 181
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["at_attribute_rules"] ?? null), "text_group_empty", [], "any", false, false, false, 181), "js");
        yield "</div>';
            } else {
                html += '<div class=\"border rounded p-2\" style=\"max-height: 160px; overflow-y: auto;\">';

                \$.each(json.attributes, function(i, item) {
                    html += '<a href=\"' + item.edit + '\" target=\"_blank\" class=\"badge text-decoration-none me-1 mb-1 ' + (item.current ? 'bg-primary' : 'bg-light text-dark border') + '\"' + (item.current ? ' title=\"";
        // line 186
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["at_attribute_rules"] ?? null), "text_current", [], "any", false, false, false, 186), "js");
        yield "\"' : '') + '>' + esc(item.name) + '</a>';
                });

                html += '</div>';
            }

            box.html(html).removeClass('d-none');
        });
    }

    group.on('change', load);

    load();
})();
//--></script>";
        // line 200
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
        return "wadmin/view/template/catalog/attribute_form.twig";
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
        return array (  370 => 200,  353 => 186,  345 => 181,  339 => 178,  335 => 177,  263 => 108,  255 => 103,  237 => 88,  225 => 79,  195 => 52,  187 => 49,  182 => 47,  177 => 44,  167 => 42,  156 => 40,  150 => 39,  147 => 38,  143 => 37,  138 => 35,  131 => 31,  128 => 30,  113 => 28,  109 => 27,  105 => 26,  99 => 23,  94 => 21,  89 => 19,  82 => 14,  71 => 12,  67 => 11,  62 => 9,  55 => 7,  51 => 6,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{{ header }}{{ column_left }}
<div id=\"content\">
  <div class=\"page-header\">
    <div class=\"container-fluid\">
      <div class=\"float-end\">
        <button type=\"submit\" form=\"form-attribute\" data-bs-toggle=\"tooltip\" title=\"{{ button_save }}\" class=\"btn btn-primary\"><i class=\"fa-solid fa-floppy-disk\"></i></button>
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
        <form id=\"form-attribute\" action=\"{{ save }}\" method=\"post\" data-oc-toggle=\"ajax\">
          <div class=\"row mb-3 required\">
            <label for=\"input-attribute-group\" class=\"col-sm-2 col-form-label required\">{{ entry_attribute_group }}</label>
            <div class=\"col-sm-10\">
              <select name=\"attribute_group_id\" id=\"input-attribute-group\" class=\"form-select\">
                <option value=\"0\">{{ at_attribute_rules.text_select_group }}</option>
                {% for attribute_group in attribute_groups %}
                  <option value=\"{{ attribute_group.attribute_group_id }}\"{% if attribute_group.attribute_group_id == attribute_group_id %} selected{% endif %}>{{ attribute_group.name }}</option>
                {% endfor %}
              </select>
              <div id=\"error-attribute-group\" class=\"invalid-feedback\"></div><div id=\"at-group-first-hint\" class=\"form-text text-warning\">{{ at_attribute_rules.text_group_first }}</div><div id=\"at-group-list\" class=\"small mt-2 d-none\"></div>
            </div>
          </div>
          <div class=\"row mb-3 required\">
            <label class=\"col-sm-2 col-form-label\">{{ entry_name }}</label>
            <div class=\"col-sm-10\">
              {% for language in languages %}
                <div class=\"input-group\">
                  <div class=\"input-group-text\"><img src=\"{{ language.image }}\" title=\"{{ language.name }}\"/></div>
                  <input type=\"text\" name=\"attribute_description[{{ language.language_id }}][name]\" value=\"{{ attribute_description[language.language_id] ? attribute_description[language.language_id].name }}\" id=\"input-name-{{ language.language_id }}\" placeholder=\"{{ entry_name }}\" class=\"form-control\"/>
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
          <input type=\"hidden\" name=\"attribute_id\" value=\"{{ attribute_id }}\" id=\"input-attribute-id\"/>
        </form>
      </div>
    </div>
  </div>
</div>
<script type=\"text/javascript\"><!--
(function() {
    var type = 'attribute';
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
//--></script><script type=\"text/javascript\"><!--
(function() {
    var group = \$('#input-attribute-group');

    function toggleNames(focus) {
        var empty = !parseInt(group.val() || 0, 10);

        \$('input[id^=\"input-name-\"]').prop('readonly', empty).toggleClass('bg-light', empty);
        \$('#at-group-first-hint').toggleClass('d-none', !empty);

        if (!empty && focus) {
            \$('input[id^=\"input-name-\"]').first().trigger('focus');
        }
    }

    group.on('change', function() {
        toggleNames(true);
    });

    toggleNames(false);
})();
//--></script><script type=\"text/javascript\"><!--
(function() {
    var group = \$('#input-attribute-group');
    var box = \$('#at-group-list');
    var request;

    function esc(text) {
        return \$('<span/>').text(text).html();
    }

    function load() {
        var group_id = parseInt(group.val() || 0, 10);

        if (request) {
            request.abort();
        }

        if (!group_id) {
            box.addClass('d-none').html('');

            return;
        }

        request = \$.getJSON('{{ at_attribute_rules.group_list_url }}'.replaceAll('&amp;', '&') + '&attribute_group_id=' + group_id + '&attribute_id=' + (\$('#input-attribute-id').val() || 0), function(json) {
            var html = '<div class=\"text-muted mb-1\">' + esc('{{ at_attribute_rules.text_group_list|e('js') }}'.replace('%s', json.total)) + '</div>';

            if (!json.total) {
                html += '<div class=\"text-muted fst-italic\">{{ at_attribute_rules.text_group_empty|e('js') }}</div>';
            } else {
                html += '<div class=\"border rounded p-2\" style=\"max-height: 160px; overflow-y: auto;\">';

                \$.each(json.attributes, function(i, item) {
                    html += '<a href=\"' + item.edit + '\" target=\"_blank\" class=\"badge text-decoration-none me-1 mb-1 ' + (item.current ? 'bg-primary' : 'bg-light text-dark border') + '\"' + (item.current ? ' title=\"{{ at_attribute_rules.text_current|e('js') }}\"' : '') + '>' + esc(item.name) + '</a>';
                });

                html += '</div>';
            }

            box.html(html).removeClass('d-none');
        });
    }

    group.on('change', load);

    load();
})();
//--></script>{{ footer }}
", "wadmin/view/template/catalog/attribute_form.twig", "");
    }
}
