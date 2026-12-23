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

/* extension/user_product_acl/admin/view/template/acl/user_acl_tab.twig */
class __TwigTemplate_78cf2e85131d27445ff27bb8332599d9 extends Template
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
        yield "<div id=\"tab-product-acl\" class=\"tab-pane\">
  <div class=\"alert alert-info mb-3\">";
        // line 2
        yield ($context["text_acl_intro"] ?? null);
        yield "</div>

  <fieldset class=\"mb-4\">
    <legend class=\"fw-bold border-bottom pb-2 mb-3\">
      <i class=\"fa-solid fa-box me-1\"></i> ";
        // line 6
        yield ($context["text_product_permissions"] ?? null);
        yield "
    </legend>

    <div class=\"row mb-3\">
      <label class=\"col-sm-3 col-form-label\">";
        // line 10
        yield ($context["entry_mode"] ?? null);
        yield "</label>
      <div class=\"col-sm-9\">
        <select name=\"acl_product[mode]\" id=\"input-product-mode\" class=\"form-select\">
          <option value=\"none\"       ";
        // line 13
        if ((($context["product_mode"] ?? null) == "none")) {
            yield "selected";
        }
        yield ">";
        yield ($context["text_mode_none"] ?? null);
        yield "</option>
          <option value=\"all\"        ";
        // line 14
        if ((($context["product_mode"] ?? null) == "all")) {
            yield "selected";
        }
        yield ">";
        yield ($context["text_mode_all"] ?? null);
        yield "</option>
          <option value=\"specific\"   ";
        // line 15
        if ((($context["product_mode"] ?? null) == "specific")) {
            yield "selected";
        }
        yield ">";
        yield ($context["text_mode_specific"] ?? null);
        yield "</option>
          <option value=\"all_except\" ";
        // line 16
        if ((($context["product_mode"] ?? null) == "all_except")) {
            yield "selected";
        }
        yield ">";
        yield ($context["text_mode_all_except"] ?? null);
        yield "</option>
        </select>
        <div class=\"form-text\">";
        // line 18
        yield ($context["help_mode"] ?? null);
        yield "</div>
      </div>
    </div>

    <div class=\"row mb-3\">
      <label class=\"col-sm-3 col-form-label\">";
        // line 23
        yield ($context["help_crud"] ?? null);
        yield "</label>
      <div class=\"col-sm-9\">
        <div class=\"d-flex gap-4 flex-wrap pt-2\">
          <div class=\"form-check\">
            <input type=\"checkbox\" name=\"acl_product[can_create]\" value=\"1\" id=\"input-product-create\" class=\"form-check-input\"";
        // line 27
        if (($context["product_can_create"] ?? null)) {
            yield " checked";
        }
        yield "/>
            <label class=\"form-check-label\" for=\"input-product-create\">";
        // line 28
        yield ($context["entry_can_create"] ?? null);
        yield "</label>
          </div>
          <div class=\"form-check\">
            <input type=\"checkbox\" name=\"acl_product[can_read]\" value=\"1\" id=\"input-product-read\" class=\"form-check-input\"";
        // line 31
        if (($context["product_can_read"] ?? null)) {
            yield " checked";
        }
        yield "/>
            <label class=\"form-check-label\" for=\"input-product-read\">";
        // line 32
        yield ($context["entry_can_read"] ?? null);
        yield "</label>
          </div>
          <div class=\"form-check\">
            <input type=\"checkbox\" name=\"acl_product[can_update]\" value=\"1\" id=\"input-product-update\" class=\"form-check-input\"";
        // line 35
        if (($context["product_can_update"] ?? null)) {
            yield " checked";
        }
        yield "/>
            <label class=\"form-check-label\" for=\"input-product-update\">";
        // line 36
        yield ($context["entry_can_update"] ?? null);
        yield "</label>
          </div>
          <div class=\"form-check\">
            <input type=\"checkbox\" name=\"acl_product[can_delete]\" value=\"1\" id=\"input-product-delete\" class=\"form-check-input\"";
        // line 39
        if (($context["product_can_delete"] ?? null)) {
            yield " checked";
        }
        yield "/>
            <label class=\"form-check-label\" for=\"input-product-delete\">";
        // line 40
        yield ($context["entry_can_delete"] ?? null);
        yield "</label>
          </div>
        </div>
      </div>
    </div>

    <div id=\"product-exceptions-row\" ";
        // line 46
        if (((($context["product_mode"] ?? null) == "none") || (($context["product_mode"] ?? null) == "all"))) {
            yield "style=\"display:none\"";
        }
        yield ">
      <div class=\"row mb-3\">
        <label class=\"col-sm-3 col-form-label\">";
        // line 48
        yield ($context["entry_categories_access"] ?? null);
        yield "</label>
        <div class=\"col-sm-9\">
          <input type=\"text\"
                 id=\"input-acl-product-category\"
                 data-oc-target=\"autocomplete-acl-product-category\"
                 class=\"form-control\"
                 placeholder=\"";
        // line 54
        yield ($context["placeholder_search_category"] ?? null);
        yield "\"
                 autocomplete=\"off\"/>
          <ul id=\"autocomplete-acl-product-category\" class=\"dropdown-menu\"></ul>
          <div class=\"input-group\">
            <div class=\"form-control p-0\" style=\"height: 150px; overflow: auto;\">
              <table id=\"acl-product-category-list\" class=\"table table-sm table-hover table-borderless m-0\">
                <tbody>
                  ";
        // line 61
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["product_category_names"] ?? null));
        foreach ($context['_seq'] as $context["id"] => $context["name"]) {
            // line 62
            yield "                    <tr id=\"acl-product-category-row-";
            yield $context["id"];
            yield "\">
                      <td>";
            // line 63
            yield $context["name"];
            yield "<input type=\"hidden\" name=\"acl_product[category_access][]\" value=\"";
            yield $context["id"];
            yield "\"/></td>
                      <td class=\"text-end\"><button type=\"button\" class=\"btn btn-danger btn-sm acl-remove\"><i class=\"fa-solid fa-minus-circle\"></i></button></td>
                    </tr>
                  ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['id'], $context['name'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 67
        yield "                </tbody>
              </table>
            </div>
          </div>
          <div class=\"form-text\">";
        // line 71
        yield ($context["help_categories_access"] ?? null);
        yield "</div>
        </div>
      </div>
    </div>

  </fieldset>
</div>

<script>
\$(function() {
    \$('#input-product-mode').on('change', function() {
        var mode = \$(this).val();
        \$('#product-exceptions-row').toggle(mode !== 'none' && mode !== 'all');
    });

    \$('#acl-product-category-list').on('click', '.acl-remove', function() {
        \$(this).closest('tr').remove();
    });

    \$('#input-acl-product-category').autocomplete({
        'source': function(request, response) {
            \$.ajax({
                url: 'index.php?route=extension/user_product_acl/acl/user_acl.autocompleteProductCategories&user_token=";
        // line 93
        yield ($context["user_token"] ?? null);
        yield "&filter_name=' + encodeURIComponent(request),
                dataType: 'json',
                success: function(json) {
                    response(\$.map(json, function(item) {
                        return { label: item['label'], value: item['id'] };
                    }));
                }
            });
        },
        'select': function(item) {
            \$('#input-acl-product-category').val('');
            if (\$('#acl-product-category-row-' + item['value']).length) return;
            var html = '<tr id=\"acl-product-category-row-' + item['value'] + '\">'
                + '<td>' + item['label'] + '<input type=\"hidden\" name=\"acl_product[category_access][]\" value=\"' + item['value'] + '\"/></td>'
                + '<td class=\"text-end\"><button type=\"button\" class=\"btn btn-danger btn-sm acl-remove\"><i class=\"fa-solid fa-minus-circle\"></i></button></td>'
                + '</tr>';
            \$('#acl-product-category-list tbody').append(html);
        }
    });
});
</script>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "extension/user_product_acl/admin/view/template/acl/user_acl_tab.twig";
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
        return array (  242 => 93,  217 => 71,  211 => 67,  199 => 63,  194 => 62,  190 => 61,  180 => 54,  171 => 48,  164 => 46,  155 => 40,  149 => 39,  143 => 36,  137 => 35,  131 => 32,  125 => 31,  119 => 28,  113 => 27,  106 => 23,  98 => 18,  89 => 16,  81 => 15,  73 => 14,  65 => 13,  59 => 10,  52 => 6,  45 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<div id=\"tab-product-acl\" class=\"tab-pane\">
  <div class=\"alert alert-info mb-3\">{{ text_acl_intro }}</div>

  <fieldset class=\"mb-4\">
    <legend class=\"fw-bold border-bottom pb-2 mb-3\">
      <i class=\"fa-solid fa-box me-1\"></i> {{ text_product_permissions }}
    </legend>

    <div class=\"row mb-3\">
      <label class=\"col-sm-3 col-form-label\">{{ entry_mode }}</label>
      <div class=\"col-sm-9\">
        <select name=\"acl_product[mode]\" id=\"input-product-mode\" class=\"form-select\">
          <option value=\"none\"       {% if product_mode == 'none'       %}selected{% endif %}>{{ text_mode_none }}</option>
          <option value=\"all\"        {% if product_mode == 'all'        %}selected{% endif %}>{{ text_mode_all }}</option>
          <option value=\"specific\"   {% if product_mode == 'specific'   %}selected{% endif %}>{{ text_mode_specific }}</option>
          <option value=\"all_except\" {% if product_mode == 'all_except' %}selected{% endif %}>{{ text_mode_all_except }}</option>
        </select>
        <div class=\"form-text\">{{ help_mode }}</div>
      </div>
    </div>

    <div class=\"row mb-3\">
      <label class=\"col-sm-3 col-form-label\">{{ help_crud }}</label>
      <div class=\"col-sm-9\">
        <div class=\"d-flex gap-4 flex-wrap pt-2\">
          <div class=\"form-check\">
            <input type=\"checkbox\" name=\"acl_product[can_create]\" value=\"1\" id=\"input-product-create\" class=\"form-check-input\"{% if product_can_create %} checked{% endif %}/>
            <label class=\"form-check-label\" for=\"input-product-create\">{{ entry_can_create }}</label>
          </div>
          <div class=\"form-check\">
            <input type=\"checkbox\" name=\"acl_product[can_read]\" value=\"1\" id=\"input-product-read\" class=\"form-check-input\"{% if product_can_read %} checked{% endif %}/>
            <label class=\"form-check-label\" for=\"input-product-read\">{{ entry_can_read }}</label>
          </div>
          <div class=\"form-check\">
            <input type=\"checkbox\" name=\"acl_product[can_update]\" value=\"1\" id=\"input-product-update\" class=\"form-check-input\"{% if product_can_update %} checked{% endif %}/>
            <label class=\"form-check-label\" for=\"input-product-update\">{{ entry_can_update }}</label>
          </div>
          <div class=\"form-check\">
            <input type=\"checkbox\" name=\"acl_product[can_delete]\" value=\"1\" id=\"input-product-delete\" class=\"form-check-input\"{% if product_can_delete %} checked{% endif %}/>
            <label class=\"form-check-label\" for=\"input-product-delete\">{{ entry_can_delete }}</label>
          </div>
        </div>
      </div>
    </div>

    <div id=\"product-exceptions-row\" {% if product_mode == 'none' or product_mode == 'all' %}style=\"display:none\"{% endif %}>
      <div class=\"row mb-3\">
        <label class=\"col-sm-3 col-form-label\">{{ entry_categories_access }}</label>
        <div class=\"col-sm-9\">
          <input type=\"text\"
                 id=\"input-acl-product-category\"
                 data-oc-target=\"autocomplete-acl-product-category\"
                 class=\"form-control\"
                 placeholder=\"{{ placeholder_search_category }}\"
                 autocomplete=\"off\"/>
          <ul id=\"autocomplete-acl-product-category\" class=\"dropdown-menu\"></ul>
          <div class=\"input-group\">
            <div class=\"form-control p-0\" style=\"height: 150px; overflow: auto;\">
              <table id=\"acl-product-category-list\" class=\"table table-sm table-hover table-borderless m-0\">
                <tbody>
                  {% for id, name in product_category_names %}
                    <tr id=\"acl-product-category-row-{{ id }}\">
                      <td>{{ name }}<input type=\"hidden\" name=\"acl_product[category_access][]\" value=\"{{ id }}\"/></td>
                      <td class=\"text-end\"><button type=\"button\" class=\"btn btn-danger btn-sm acl-remove\"><i class=\"fa-solid fa-minus-circle\"></i></button></td>
                    </tr>
                  {% endfor %}
                </tbody>
              </table>
            </div>
          </div>
          <div class=\"form-text\">{{ help_categories_access }}</div>
        </div>
      </div>
    </div>

  </fieldset>
</div>

<script>
\$(function() {
    \$('#input-product-mode').on('change', function() {
        var mode = \$(this).val();
        \$('#product-exceptions-row').toggle(mode !== 'none' && mode !== 'all');
    });

    \$('#acl-product-category-list').on('click', '.acl-remove', function() {
        \$(this).closest('tr').remove();
    });

    \$('#input-acl-product-category').autocomplete({
        'source': function(request, response) {
            \$.ajax({
                url: 'index.php?route=extension/user_product_acl/acl/user_acl.autocompleteProductCategories&user_token={{ user_token }}&filter_name=' + encodeURIComponent(request),
                dataType: 'json',
                success: function(json) {
                    response(\$.map(json, function(item) {
                        return { label: item['label'], value: item['id'] };
                    }));
                }
            });
        },
        'select': function(item) {
            \$('#input-acl-product-category').val('');
            if (\$('#acl-product-category-row-' + item['value']).length) return;
            var html = '<tr id=\"acl-product-category-row-' + item['value'] + '\">'
                + '<td>' + item['label'] + '<input type=\"hidden\" name=\"acl_product[category_access][]\" value=\"' + item['value'] + '\"/></td>'
                + '<td class=\"text-end\"><button type=\"button\" class=\"btn btn-danger btn-sm acl-remove\"><i class=\"fa-solid fa-minus-circle\"></i></button></td>'
                + '</tr>';
            \$('#acl-product-category-list tbody').append(html);
        }
    });
});
</script>
", "extension/user_product_acl/admin/view/template/acl/user_acl_tab.twig", "D:\\XAMPP\\htdocs\\final-demo\\extension\\user_product_acl\\admin\\view\\template\\acl\\user_acl_tab.twig");
    }
}
