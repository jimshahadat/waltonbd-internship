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

/* extension/extra_tab/admin/view/template/module/extra_tab.twig */
class __TwigTemplate_6046e3ba0069376cdea4e2def7cb381b extends Template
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
        yield "
";
        // line 2
        yield ($context["column_left"] ?? null);
        yield "
<div id=\"content\">
  <div class=\"page-header\">
    <div class=\"container-fluid\">
      <div class=\"float-end\">
        <button type=\"submit\" form=\"form-module\" data-bs-toggle=\"tooltip\" title=\"";
        // line 7
        yield ($context["button_save"] ?? null);
        yield "\" class=\"btn btn-primary\"><i class=\"fa-solid fa-floppy-disk\"></i></button>
        <a href=\"";
        // line 8
        yield ($context["back"] ?? null);
        yield "\" data-bs-toggle=\"tooltip\" title=\"";
        yield ($context["button_back"] ?? null);
        yield "\" class=\"btn btn-light\"><i class=\"fa-solid fa-reply\"></i></a></div>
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
    <div class=\"card mb-3\">
      <div class=\"card-header\"><i class=\"fa-solid fa-pencil\"></i> ";
        // line 19
        yield ($context["tab_setting"] ?? null);
        yield "</div>
      <div class=\"card-body\">
        <form id=\"form-module\" action=\"";
        // line 21
        yield ($context["save"] ?? null);
        yield "\" method=\"post\" data-oc-toggle=\"ajax\">
          <div class=\"row mb-3\">
            <label for=\"input-status\" class=\"col-sm-2 col-form-label\">";
        // line 23
        yield ($context["entry_status"] ?? null);
        yield "</label>
            <div class=\"col-sm-10\">
              <div class=\"form-check form-switch form-switch-lg\">
                <input type=\"hidden\" name=\"module_extra_tab_status\" value=\"0\"/>
                <input type=\"checkbox\" name=\"module_extra_tab_status\" value=\"1\" id=\"input-status\" class=\"form-check-input\"";
        // line 27
        if (($context["module_extra_tab_status"] ?? null)) {
            yield " checked";
        }
        yield "/>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
    <div class=\"row\">
      <div class=\"col-lg-6\">
        <div class=\"card mb-3\">
          <div class=\"card-header\"><i class=\"fa-solid fa-folder-plus\"></i> <span id=\"tab-form-title\">";
        // line 37
        yield ($context["text_add"] ?? null);
        yield "</span></div>
          <div class=\"card-body\">
            <form id=\"form-extra-tab\" action=\"";
        // line 39
        yield ($context["tab_save"] ?? null);
        yield "\" method=\"post\" data-oc-toggle=\"ajax\" data-oc-load=\"";
        yield ($context["tab_list"] ?? null);
        yield "\" data-oc-target=\"#tab-list\">
              <input type=\"hidden\" name=\"extra_tab_id\" value=\"0\"/>
              <div class=\"row mb-3 required\">
                <label for=\"input-name\" class=\"col-sm-3 col-form-label\">";
        // line 42
        yield ($context["entry_name"] ?? null);
        yield "</label>
                <div class=\"col-sm-9\">
                  <input type=\"text\" name=\"name\" value=\"\" maxlength=\"50\" placeholder=\"";
        // line 44
        yield ($context["entry_name"] ?? null);
        yield "\" id=\"input-name\" class=\"form-control\"/>
                  <div class=\"form-text\">";
        // line 45
        yield ($context["help_name"] ?? null);
        yield "</div>
                  <div id=\"error-name\" class=\"invalid-feedback\"></div>
                </div>
              </div>
              <div class=\"row mb-3\">
                <label for=\"input-note\" class=\"col-sm-3 col-form-label\">";
        // line 50
        yield ($context["entry_note"] ?? null);
        yield "</label>
                <div class=\"col-sm-9\">
                  <input type=\"text\" name=\"note\" value=\"\" maxlength=\"50\" placeholder=\"";
        // line 52
        yield ($context["entry_note"] ?? null);
        yield "\" id=\"input-note\" class=\"form-control\"/>
                  <div class=\"form-text\">";
        // line 53
        yield ($context["help_note"] ?? null);
        yield "</div>
                  <div id=\"error-note\" class=\"invalid-feedback\"></div>
                </div>
              </div>
              <div class=\"row mb-3\">
                <label for=\"input-input-type\" class=\"col-sm-3 col-form-label\">";
        // line 58
        yield ($context["entry_input_type"] ?? null);
        yield "</label>
                <div class=\"col-sm-9\">
                  <select name=\"input_type\" id=\"input-input-type\" class=\"form-select\">
                    <option value=\"template\">";
        // line 61
        yield ($context["text_template"] ?? null);
        yield "</option>
                    <option value=\"user\">";
        // line 62
        yield ($context["text_user"] ?? null);
        yield "</option>
                  </select>
                  <div class=\"form-text\">";
        // line 64
        yield ($context["help_input_type"] ?? null);
        yield "</div>
                  <div id=\"error-input-type\" class=\"invalid-feedback\"></div>
                </div>
              </div>
              <div id=\"row-content-type\" class=\"row mb-3\" style=\"display: none;\">
                <label for=\"input-content-type\" class=\"col-sm-3 col-form-label\">";
        // line 69
        yield ($context["entry_content_type"] ?? null);
        yield "</label>
                <div class=\"col-sm-9\">
                  <select name=\"content_type\" id=\"input-content-type\" class=\"form-select\">
                    <option value=\"\"></option>
                    <option value=\"youtube\">";
        // line 73
        yield ($context["text_youtube"] ?? null);
        yield "</option>
                    <option value=\"manual\">";
        // line 74
        yield ($context["text_manual"] ?? null);
        yield "</option>
                    <option value=\"warranty\">";
        // line 75
        yield ($context["text_warranty"] ?? null);
        yield "</option>
                    <option value=\"others\">";
        // line 76
        yield ($context["text_others"] ?? null);
        yield "</option>
                  </select>
                  <div class=\"form-text\">";
        // line 78
        yield ($context["help_content_type"] ?? null);
        yield "</div>
                  <div id=\"error-content-type\" class=\"invalid-feedback\"></div>
                </div>
              </div>
              <div id=\"row-details\" class=\"row mb-3 required\">
                <label for=\"input-details\" class=\"col-sm-3 col-form-label\">";
        // line 83
        yield ($context["entry_details"] ?? null);
        yield "</label>
                <div class=\"col-sm-9\">
                  <textarea name=\"details\" rows=\"10\" placeholder=\"";
        // line 85
        yield ($context["entry_details"] ?? null);
        yield "\" id=\"input-details\" data-oc-toggle=\"ckeditor\" data-lang=\"";
        yield ($context["ckeditor"] ?? null);
        yield "\" class=\"form-control\"></textarea>
                  <div class=\"form-text\">";
        // line 86
        yield ($context["help_details"] ?? null);
        yield "</div>
                  <div id=\"error-details\" class=\"invalid-feedback\"></div>
                </div>
              </div>
              <div class=\"row mb-3\">
                <label for=\"input-sort-order\" class=\"col-sm-3 col-form-label\">";
        // line 91
        yield ($context["entry_sort_order"] ?? null);
        yield "</label>
                <div class=\"col-sm-9\">
                  <input type=\"number\" name=\"sort_order\" value=\"0\" placeholder=\"";
        // line 93
        yield ($context["entry_sort_order"] ?? null);
        yield "\" id=\"input-sort-order\" class=\"form-control\"/>
                </div>
              </div>
              <div class=\"row mb-3\">
                <label class=\"col-sm-3 col-form-label\">";
        // line 97
        yield ($context["entry_status"] ?? null);
        yield "</label>
                <div class=\"col-sm-9\">
                  <div class=\"form-check form-switch form-switch-lg\">
                    <input type=\"hidden\" name=\"status\" value=\"0\"/>
                    <input type=\"checkbox\" name=\"status\" value=\"1\" id=\"input-tab-status\" class=\"form-check-input\" checked/>
                  </div>
                </div>
              </div>
              <div class=\"text-end\">
                <button type=\"button\" id=\"button-tab-cancel\" class=\"btn btn-light\"><i class=\"fa-solid fa-rotate-left\"></i> ";
        // line 106
        yield ($context["button_cancel"] ?? null);
        yield "</button>
                <button type=\"submit\" class=\"btn btn-primary\"><i class=\"fa-solid fa-floppy-disk\"></i> ";
        // line 107
        yield ($context["button_save"] ?? null);
        yield "</button>
              </div>
            </form>
          </div>
        </div>
      </div>
      <div class=\"col-lg-6\">
        <div class=\"card\">
          <div class=\"card-header\"><i class=\"fa-solid fa-list\"></i> ";
        // line 115
        yield ($context["text_tab"] ?? null);
        yield "</div>
          <div class=\"card-body\">
            <div id=\"tab-list\">";
        // line 117
        yield ($context["list"] ?? null);
        yield "</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<script type=\"text/javascript\"><!--
var extraTabListUrl = '";
        // line 125
        yield ($context["tab_list"] ?? null);
        yield "'.replaceAll('&amp;', '&');
var extraTabGetUrl = '";
        // line 126
        yield ($context["tab_get"] ?? null);
        yield "'.replaceAll('&amp;', '&');
var extraTabDeleteUrl = '";
        // line 127
        yield ($context["tab_delete"] ?? null);
        yield "'.replaceAll('&amp;', '&');

\$('#input-details').ckeditor({
    language: '";
        // line 130
        yield ($context["ckeditor"] ?? null);
        yield "'
});

function extraTabEditor() {
    return CKEDITOR.instances['input-details'];
}

// Starter HTML/CSS shown in Details when a Content Type is picked. These are
// only a layout: the placeholders are filled in per product on the storefront.
var extraTabTemplates = {
    'youtube': '<div class=\"extra-tab-video-item\" style=\"border:1px solid #eee; border-radius:16px; padding:16px; margin-bottom:16px;\">\\n  <div style=\"display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:12px; flex-wrap:wrap;\">\\n    <div style=\"display:flex; align-items:center; gap:12px;\">\\n      <span style=\"display:flex; align-items:center; justify-content:center; width:44px; height:44px; border-radius:9999px; background:rgba(108,127,216,0.12); color:#6c7fd8; flex-shrink:0;\">\\n        <i class=\"fa-solid fa-play\" style=\"font-size:16px;\"></i>\\n      </span>\\n      <span style=\"font-size:15px; font-weight:500; color:#3d4750;\">";
        // line 140
        yield ($context["video_title"] ?? null);
        yield "</span>\\n    </div>\\n    <a href=\"";
        yield ($context["video_url"] ?? null);
        yield "\" target=\"_blank\" rel=\"noopener noreferrer\" style=\"display:inline-flex; align-items:center; gap:8px; padding:8px 16px; border-radius:9999px; background:#6c7fd8; color:#fff; font-size:13px; font-weight:600; text-decoration:none; white-space:nowrap;\">\\n      <i class=\"fa-brands fa-youtube\"></i> Watch on YouTube\\n    </a>\\n  </div>\\n  <div style=\"position:relative; width:100%; padding-top:56.25%; border-radius:12px; overflow:hidden; background:#000;\">\\n    <iframe src=\"";
        yield ($context["video_embed"] ?? null);
        yield "\" title=\"";
        yield ($context["video_title"] ?? null);
        yield "\" frameborder=\"0\" referrerpolicy=\"strict-origin-when-cross-origin\" allow=\"accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share\" allowfullscreen style=\"position:absolute; top:0; left:0; width:100%; height:100%; border:0;\"></iframe>\\n  </div>\\n</div>',
    'manual': '<div class=\"extra-tab-manual-item\" style=\"display:flex; align-items:center; justify-content:space-between; gap:16px; border:1px solid #eee; border-radius:16px; padding:16px; margin-bottom:12px;\">\\n  <div style=\"display:flex; align-items:center; gap:12px; min-width:0;\">\\n    <span style=\"font-size:15px; font-weight:500; color:#3d4750; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;\">";
        // line 141
        yield ($context["manual_title"] ?? null);
        yield "</span>\\n  </div>\\n  <a href=\"";
        yield ($context["manual_url"] ?? null);
        yield "\" target=\"_blank\" rel=\"noopener noreferrer\" style=\"display:inline-flex; align-items:center; gap:8px; padding:10px 20px; border-radius:9999px; background:#6c7fd8; color:#fff; font-size:14px; font-weight:600; text-decoration:none; white-space:nowrap; flex-shrink:0;\">Download</a>\\n</div>',
    'warranty': '<div class=\"extra-tab-warranty\" style=\"border:1px solid #eee; border-radius:16px; padding:20px;\">\\n  <div style=\"display:flex; align-items:center; gap:12px; margin-bottom:16px;\">\\n    <span style=\"display:flex; align-items:center; justify-content:center; width:44px; height:44px; border-radius:9999px; background:rgba(108,127,216,0.12); color:#6c7fd8; flex-shrink:0;\">\\n      <i class=\"fa-solid fa-shield-halved\" style=\"font-size:18px;\"></i>\\n    </span>\\n    <div>\\n      <div style=\"font-size:13px; color:#686e7d;\">";
        // line 142
        yield ($context["warranty_year_label"] ?? null);
        yield "</div>\\n      <div style=\"font-size:17px; font-weight:600; color:#3d4750;\">";
        yield ($context["warranty_year"] ?? null);
        yield "</div>\\n    </div>\\n  </div>\\n  <div class=\"extra-tab-warranty-details\" style=\"font-size:15px; line-height:26px; color:#3d4750; border-top:1px solid #eee; padding-top:16px;\">\\n    ";
        yield ($context["warranty_details"] ?? null);
        yield "\\n  </div>\\n</div>'
};

// Details are required for a Template only. Content Type only applies to
// \"User can modify\", and choosing one refills Details with its starter layout.
function extraTabToggleRequired() {
    var isTemplate = \$('#input-input-type').val() == 'template';

    \$('#row-details').toggleClass('required', isTemplate);
    \$('#row-content-type').toggle(!isTemplate);
}

\$('#input-input-type').on('change', extraTabToggleRequired);

\$('#input-content-type').on('change', function() {
    var template = extraTabTemplates[\$(this).val()];

    if (template) {
        extraTabEditor().setData(template);
    }
});

function extraTabResetForm() {
    var form = \$('#form-extra-tab');

    form.find('input[name=\\'extra_tab_id\\']').val(0);
    form.find('input[name=\\'name\\']').val('');
    form.find('input[name=\\'note\\']').val('');
    form.find('select[name=\\'input_type\\']').val('template');
    form.find('select[name=\\'content_type\\']').val('');
    form.find('input[name=\\'sort_order\\']').val(0);
    form.find('.is-invalid').removeClass('is-invalid');
    form.find('.invalid-feedback').removeClass('d-block').html('');

    extraTabEditor().setData('');

    \$('#input-tab-status').prop('checked', true);
    \$('#tab-form-title').html('";
        // line 179
        yield ($context["text_add"] ?? null);
        yield "');

    extraTabToggleRequired();
}

function extraTabAlert(type, message) {
    \$('#alert').prepend('<div class=\"alert alert-' + type + ' alert-dismissible\"><i class=\"fa-solid fa-circle-' + (type == 'success' ? 'check' : 'exclamation') + '\"></i> ' + message + ' <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\"></button></div>');
}

\$('#button-tab-cancel').on('click', function() {
    extraTabResetForm();
});

// The list itself is refreshed by data-oc-load, this only clears the form.
\$(document).ajaxSuccess(function(event, xhr, settings) {
    if (settings.url && settings.url.indexOf('extra_tab.saveTab') !== -1 && xhr.responseJSON && xhr.responseJSON['success']) {
        extraTabResetForm();
    }
});

\$('#tab-list').on('click', '.extra-tab-edit', function(e) {
    e.preventDefault();

    \$.ajax({
        url: extraTabGetUrl + '&extra_tab_id=' + \$(this).attr('data-id'),
        dataType: 'json',
        success: function(json) {
            \$('.alert-dismissible').remove();

            if (json['error']) {
                extraTabAlert('danger', json['error']);

                return;
            }

            var form = \$('#form-extra-tab');

            form.find('input[name=\\'extra_tab_id\\']').val(json['tab']['extra_tab_id']);
            form.find('input[name=\\'name\\']').val(json['tab']['name']);
            form.find('input[name=\\'note\\']').val(json['tab']['note']);
            form.find('select[name=\\'input_type\\']').val(json['tab']['input_type']);
            form.find('select[name=\\'content_type\\']').val(json['tab']['content_type']);
            form.find('input[name=\\'sort_order\\']').val(json['tab']['sort_order']);
            form.find('.is-invalid').removeClass('is-invalid');
            form.find('.invalid-feedback').removeClass('d-block').html('');

            extraTabEditor().setData(json['tab']['details']);

            \$('#input-tab-status').prop('checked', json['tab']['status'] == 1);
            \$('#tab-form-title').html('";
        // line 228
        yield ($context["text_edit"] ?? null);
        yield "');

            extraTabToggleRequired();
        },
        error: function(xhr) {
            console.log(xhr.responseText);
        }
    });
});

\$('#tab-list').on('click', '.extra-tab-delete', function(e) {
    e.preventDefault();

    if (!confirm('";
        // line 241
        yield ($context["text_confirm"] ?? null);
        yield "')) {
        return;
    }

    \$.ajax({
        url: extraTabDeleteUrl,
        type: 'post',
        data: {'extra_tab_id': \$(this).attr('data-id')},
        dataType: 'json',
        success: function(json) {
            \$('.alert-dismissible').remove();

            if (json['error']) {
                extraTabAlert('danger', json['error']);
            }

            if (json['success']) {
                extraTabAlert('success', json['success']);

                extraTabResetForm();

                \$('#tab-list').load(extraTabListUrl);
            }
        },
        error: function(xhr) {
            console.log(xhr.responseText);
        }
    });
});

\$('#tab-list').on('click', '.pagination a', function(e) {
    e.preventDefault();

    \$('#tab-list').load(\$(this).attr('href'));
});
//--></script>
";
        // line 277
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
        return "extension/extra_tab/admin/view/template/module/extra_tab.twig";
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
        return array (  493 => 277,  454 => 241,  438 => 228,  386 => 179,  342 => 142,  336 => 141,  326 => 140,  313 => 130,  307 => 127,  303 => 126,  299 => 125,  288 => 117,  283 => 115,  272 => 107,  268 => 106,  256 => 97,  249 => 93,  244 => 91,  236 => 86,  230 => 85,  225 => 83,  217 => 78,  212 => 76,  208 => 75,  204 => 74,  200 => 73,  193 => 69,  185 => 64,  180 => 62,  176 => 61,  170 => 58,  162 => 53,  158 => 52,  153 => 50,  145 => 45,  141 => 44,  136 => 42,  128 => 39,  123 => 37,  108 => 27,  101 => 23,  96 => 21,  91 => 19,  84 => 14,  73 => 12,  69 => 11,  64 => 9,  58 => 8,  54 => 7,  46 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{{ header }}
{{ column_left }}
<div id=\"content\">
  <div class=\"page-header\">
    <div class=\"container-fluid\">
      <div class=\"float-end\">
        <button type=\"submit\" form=\"form-module\" data-bs-toggle=\"tooltip\" title=\"{{ button_save }}\" class=\"btn btn-primary\"><i class=\"fa-solid fa-floppy-disk\"></i></button>
        <a href=\"{{ back }}\" data-bs-toggle=\"tooltip\" title=\"{{ button_back }}\" class=\"btn btn-light\"><i class=\"fa-solid fa-reply\"></i></a></div>
      <h1>{{ heading_title }}</h1>
      <ol class=\"breadcrumb\">
        {% for breadcrumb in breadcrumbs %}
          <li class=\"breadcrumb-item\"><a href=\"{{ breadcrumb.href }}\">{{ breadcrumb.text }}</a></li>
        {% endfor %}
      </ol>
    </div>
  </div>
  <div class=\"container-fluid\">
    <div class=\"card mb-3\">
      <div class=\"card-header\"><i class=\"fa-solid fa-pencil\"></i> {{ tab_setting }}</div>
      <div class=\"card-body\">
        <form id=\"form-module\" action=\"{{ save }}\" method=\"post\" data-oc-toggle=\"ajax\">
          <div class=\"row mb-3\">
            <label for=\"input-status\" class=\"col-sm-2 col-form-label\">{{ entry_status }}</label>
            <div class=\"col-sm-10\">
              <div class=\"form-check form-switch form-switch-lg\">
                <input type=\"hidden\" name=\"module_extra_tab_status\" value=\"0\"/>
                <input type=\"checkbox\" name=\"module_extra_tab_status\" value=\"1\" id=\"input-status\" class=\"form-check-input\"{% if module_extra_tab_status %} checked{% endif %}/>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
    <div class=\"row\">
      <div class=\"col-lg-6\">
        <div class=\"card mb-3\">
          <div class=\"card-header\"><i class=\"fa-solid fa-folder-plus\"></i> <span id=\"tab-form-title\">{{ text_add }}</span></div>
          <div class=\"card-body\">
            <form id=\"form-extra-tab\" action=\"{{ tab_save }}\" method=\"post\" data-oc-toggle=\"ajax\" data-oc-load=\"{{ tab_list }}\" data-oc-target=\"#tab-list\">
              <input type=\"hidden\" name=\"extra_tab_id\" value=\"0\"/>
              <div class=\"row mb-3 required\">
                <label for=\"input-name\" class=\"col-sm-3 col-form-label\">{{ entry_name }}</label>
                <div class=\"col-sm-9\">
                  <input type=\"text\" name=\"name\" value=\"\" maxlength=\"50\" placeholder=\"{{ entry_name }}\" id=\"input-name\" class=\"form-control\"/>
                  <div class=\"form-text\">{{ help_name }}</div>
                  <div id=\"error-name\" class=\"invalid-feedback\"></div>
                </div>
              </div>
              <div class=\"row mb-3\">
                <label for=\"input-note\" class=\"col-sm-3 col-form-label\">{{ entry_note }}</label>
                <div class=\"col-sm-9\">
                  <input type=\"text\" name=\"note\" value=\"\" maxlength=\"50\" placeholder=\"{{ entry_note }}\" id=\"input-note\" class=\"form-control\"/>
                  <div class=\"form-text\">{{ help_note }}</div>
                  <div id=\"error-note\" class=\"invalid-feedback\"></div>
                </div>
              </div>
              <div class=\"row mb-3\">
                <label for=\"input-input-type\" class=\"col-sm-3 col-form-label\">{{ entry_input_type }}</label>
                <div class=\"col-sm-9\">
                  <select name=\"input_type\" id=\"input-input-type\" class=\"form-select\">
                    <option value=\"template\">{{ text_template }}</option>
                    <option value=\"user\">{{ text_user }}</option>
                  </select>
                  <div class=\"form-text\">{{ help_input_type }}</div>
                  <div id=\"error-input-type\" class=\"invalid-feedback\"></div>
                </div>
              </div>
              <div id=\"row-content-type\" class=\"row mb-3\" style=\"display: none;\">
                <label for=\"input-content-type\" class=\"col-sm-3 col-form-label\">{{ entry_content_type }}</label>
                <div class=\"col-sm-9\">
                  <select name=\"content_type\" id=\"input-content-type\" class=\"form-select\">
                    <option value=\"\"></option>
                    <option value=\"youtube\">{{ text_youtube }}</option>
                    <option value=\"manual\">{{ text_manual }}</option>
                    <option value=\"warranty\">{{ text_warranty }}</option>
                    <option value=\"others\">{{ text_others }}</option>
                  </select>
                  <div class=\"form-text\">{{ help_content_type }}</div>
                  <div id=\"error-content-type\" class=\"invalid-feedback\"></div>
                </div>
              </div>
              <div id=\"row-details\" class=\"row mb-3 required\">
                <label for=\"input-details\" class=\"col-sm-3 col-form-label\">{{ entry_details }}</label>
                <div class=\"col-sm-9\">
                  <textarea name=\"details\" rows=\"10\" placeholder=\"{{ entry_details }}\" id=\"input-details\" data-oc-toggle=\"ckeditor\" data-lang=\"{{ ckeditor }}\" class=\"form-control\"></textarea>
                  <div class=\"form-text\">{{ help_details }}</div>
                  <div id=\"error-details\" class=\"invalid-feedback\"></div>
                </div>
              </div>
              <div class=\"row mb-3\">
                <label for=\"input-sort-order\" class=\"col-sm-3 col-form-label\">{{ entry_sort_order }}</label>
                <div class=\"col-sm-9\">
                  <input type=\"number\" name=\"sort_order\" value=\"0\" placeholder=\"{{ entry_sort_order }}\" id=\"input-sort-order\" class=\"form-control\"/>
                </div>
              </div>
              <div class=\"row mb-3\">
                <label class=\"col-sm-3 col-form-label\">{{ entry_status }}</label>
                <div class=\"col-sm-9\">
                  <div class=\"form-check form-switch form-switch-lg\">
                    <input type=\"hidden\" name=\"status\" value=\"0\"/>
                    <input type=\"checkbox\" name=\"status\" value=\"1\" id=\"input-tab-status\" class=\"form-check-input\" checked/>
                  </div>
                </div>
              </div>
              <div class=\"text-end\">
                <button type=\"button\" id=\"button-tab-cancel\" class=\"btn btn-light\"><i class=\"fa-solid fa-rotate-left\"></i> {{ button_cancel }}</button>
                <button type=\"submit\" class=\"btn btn-primary\"><i class=\"fa-solid fa-floppy-disk\"></i> {{ button_save }}</button>
              </div>
            </form>
          </div>
        </div>
      </div>
      <div class=\"col-lg-6\">
        <div class=\"card\">
          <div class=\"card-header\"><i class=\"fa-solid fa-list\"></i> {{ text_tab }}</div>
          <div class=\"card-body\">
            <div id=\"tab-list\">{{ list }}</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<script type=\"text/javascript\"><!--
var extraTabListUrl = '{{ tab_list }}'.replaceAll('&amp;', '&');
var extraTabGetUrl = '{{ tab_get }}'.replaceAll('&amp;', '&');
var extraTabDeleteUrl = '{{ tab_delete }}'.replaceAll('&amp;', '&');

\$('#input-details').ckeditor({
    language: '{{ ckeditor }}'
});

function extraTabEditor() {
    return CKEDITOR.instances['input-details'];
}

// Starter HTML/CSS shown in Details when a Content Type is picked. These are
// only a layout: the placeholders are filled in per product on the storefront.
var extraTabTemplates = {
    'youtube': '<div class=\"extra-tab-video-item\" style=\"border:1px solid #eee; border-radius:16px; padding:16px; margin-bottom:16px;\">\\n  <div style=\"display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:12px; flex-wrap:wrap;\">\\n    <div style=\"display:flex; align-items:center; gap:12px;\">\\n      <span style=\"display:flex; align-items:center; justify-content:center; width:44px; height:44px; border-radius:9999px; background:rgba(108,127,216,0.12); color:#6c7fd8; flex-shrink:0;\">\\n        <i class=\"fa-solid fa-play\" style=\"font-size:16px;\"></i>\\n      </span>\\n      <span style=\"font-size:15px; font-weight:500; color:#3d4750;\">{{video_title}}</span>\\n    </div>\\n    <a href=\"{{video_url}}\" target=\"_blank\" rel=\"noopener noreferrer\" style=\"display:inline-flex; align-items:center; gap:8px; padding:8px 16px; border-radius:9999px; background:#6c7fd8; color:#fff; font-size:13px; font-weight:600; text-decoration:none; white-space:nowrap;\">\\n      <i class=\"fa-brands fa-youtube\"></i> Watch on YouTube\\n    </a>\\n  </div>\\n  <div style=\"position:relative; width:100%; padding-top:56.25%; border-radius:12px; overflow:hidden; background:#000;\">\\n    <iframe src=\"{{video_embed}}\" title=\"{{video_title}}\" frameborder=\"0\" referrerpolicy=\"strict-origin-when-cross-origin\" allow=\"accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share\" allowfullscreen style=\"position:absolute; top:0; left:0; width:100%; height:100%; border:0;\"></iframe>\\n  </div>\\n</div>',
    'manual': '<div class=\"extra-tab-manual-item\" style=\"display:flex; align-items:center; justify-content:space-between; gap:16px; border:1px solid #eee; border-radius:16px; padding:16px; margin-bottom:12px;\">\\n  <div style=\"display:flex; align-items:center; gap:12px; min-width:0;\">\\n    <span style=\"font-size:15px; font-weight:500; color:#3d4750; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;\">{{manual_title}}</span>\\n  </div>\\n  <a href=\"{{manual_url}}\" target=\"_blank\" rel=\"noopener noreferrer\" style=\"display:inline-flex; align-items:center; gap:8px; padding:10px 20px; border-radius:9999px; background:#6c7fd8; color:#fff; font-size:14px; font-weight:600; text-decoration:none; white-space:nowrap; flex-shrink:0;\">Download</a>\\n</div>',
    'warranty': '<div class=\"extra-tab-warranty\" style=\"border:1px solid #eee; border-radius:16px; padding:20px;\">\\n  <div style=\"display:flex; align-items:center; gap:12px; margin-bottom:16px;\">\\n    <span style=\"display:flex; align-items:center; justify-content:center; width:44px; height:44px; border-radius:9999px; background:rgba(108,127,216,0.12); color:#6c7fd8; flex-shrink:0;\">\\n      <i class=\"fa-solid fa-shield-halved\" style=\"font-size:18px;\"></i>\\n    </span>\\n    <div>\\n      <div style=\"font-size:13px; color:#686e7d;\">{{warranty_year_label}}</div>\\n      <div style=\"font-size:17px; font-weight:600; color:#3d4750;\">{{warranty_year}}</div>\\n    </div>\\n  </div>\\n  <div class=\"extra-tab-warranty-details\" style=\"font-size:15px; line-height:26px; color:#3d4750; border-top:1px solid #eee; padding-top:16px;\">\\n    {{warranty_details}}\\n  </div>\\n</div>'
};

// Details are required for a Template only. Content Type only applies to
// \"User can modify\", and choosing one refills Details with its starter layout.
function extraTabToggleRequired() {
    var isTemplate = \$('#input-input-type').val() == 'template';

    \$('#row-details').toggleClass('required', isTemplate);
    \$('#row-content-type').toggle(!isTemplate);
}

\$('#input-input-type').on('change', extraTabToggleRequired);

\$('#input-content-type').on('change', function() {
    var template = extraTabTemplates[\$(this).val()];

    if (template) {
        extraTabEditor().setData(template);
    }
});

function extraTabResetForm() {
    var form = \$('#form-extra-tab');

    form.find('input[name=\\'extra_tab_id\\']').val(0);
    form.find('input[name=\\'name\\']').val('');
    form.find('input[name=\\'note\\']').val('');
    form.find('select[name=\\'input_type\\']').val('template');
    form.find('select[name=\\'content_type\\']').val('');
    form.find('input[name=\\'sort_order\\']').val(0);
    form.find('.is-invalid').removeClass('is-invalid');
    form.find('.invalid-feedback').removeClass('d-block').html('');

    extraTabEditor().setData('');

    \$('#input-tab-status').prop('checked', true);
    \$('#tab-form-title').html('{{ text_add }}');

    extraTabToggleRequired();
}

function extraTabAlert(type, message) {
    \$('#alert').prepend('<div class=\"alert alert-' + type + ' alert-dismissible\"><i class=\"fa-solid fa-circle-' + (type == 'success' ? 'check' : 'exclamation') + '\"></i> ' + message + ' <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\"></button></div>');
}

\$('#button-tab-cancel').on('click', function() {
    extraTabResetForm();
});

// The list itself is refreshed by data-oc-load, this only clears the form.
\$(document).ajaxSuccess(function(event, xhr, settings) {
    if (settings.url && settings.url.indexOf('extra_tab.saveTab') !== -1 && xhr.responseJSON && xhr.responseJSON['success']) {
        extraTabResetForm();
    }
});

\$('#tab-list').on('click', '.extra-tab-edit', function(e) {
    e.preventDefault();

    \$.ajax({
        url: extraTabGetUrl + '&extra_tab_id=' + \$(this).attr('data-id'),
        dataType: 'json',
        success: function(json) {
            \$('.alert-dismissible').remove();

            if (json['error']) {
                extraTabAlert('danger', json['error']);

                return;
            }

            var form = \$('#form-extra-tab');

            form.find('input[name=\\'extra_tab_id\\']').val(json['tab']['extra_tab_id']);
            form.find('input[name=\\'name\\']').val(json['tab']['name']);
            form.find('input[name=\\'note\\']').val(json['tab']['note']);
            form.find('select[name=\\'input_type\\']').val(json['tab']['input_type']);
            form.find('select[name=\\'content_type\\']').val(json['tab']['content_type']);
            form.find('input[name=\\'sort_order\\']').val(json['tab']['sort_order']);
            form.find('.is-invalid').removeClass('is-invalid');
            form.find('.invalid-feedback').removeClass('d-block').html('');

            extraTabEditor().setData(json['tab']['details']);

            \$('#input-tab-status').prop('checked', json['tab']['status'] == 1);
            \$('#tab-form-title').html('{{ text_edit }}');

            extraTabToggleRequired();
        },
        error: function(xhr) {
            console.log(xhr.responseText);
        }
    });
});

\$('#tab-list').on('click', '.extra-tab-delete', function(e) {
    e.preventDefault();

    if (!confirm('{{ text_confirm }}')) {
        return;
    }

    \$.ajax({
        url: extraTabDeleteUrl,
        type: 'post',
        data: {'extra_tab_id': \$(this).attr('data-id')},
        dataType: 'json',
        success: function(json) {
            \$('.alert-dismissible').remove();

            if (json['error']) {
                extraTabAlert('danger', json['error']);
            }

            if (json['success']) {
                extraTabAlert('success', json['success']);

                extraTabResetForm();

                \$('#tab-list').load(extraTabListUrl);
            }
        },
        error: function(xhr) {
            console.log(xhr.responseText);
        }
    });
});

\$('#tab-list').on('click', '.pagination a', function(e) {
    e.preventDefault();

    \$('#tab-list').load(\$(this).attr('href'));
});
//--></script>
{{ footer }}
", "extension/extra_tab/admin/view/template/module/extra_tab.twig", "D:\\XAMPP\\htdocs\\final-demo\\extension\\extra_tab\\admin\\view\\template\\module\\extra_tab.twig");
    }
}
