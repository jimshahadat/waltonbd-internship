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

/* extension/b2b_contact/admin/view/template/module/b2b_contact.twig */
class __TwigTemplate_bd1fa97fa95a9b5d9f76de5ce93c45a3 extends Template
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
                <input type=\"hidden\" name=\"module_b2b_contact_status\" value=\"0\"/>
                <input type=\"checkbox\" name=\"module_b2b_contact_status\" value=\"1\" id=\"input-status\" class=\"form-check-input\"";
        // line 27
        if (($context["module_b2b_contact_status"] ?? null)) {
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
      <div class=\"col-lg-5\">
        <div class=\"card mb-3\">
          <div class=\"card-header\"><i class=\"fa-solid fa-address-book\"></i> <span id=\"contact-form-title\">";
        // line 37
        yield ($context["text_add"] ?? null);
        yield "</span></div>
          <div class=\"card-body\">
            <form id=\"form-contact\" action=\"";
        // line 39
        yield ($context["contact_save"] ?? null);
        yield "\" method=\"post\" data-oc-toggle=\"ajax\" data-oc-load=\"";
        yield ($context["contact_list"] ?? null);
        yield "\" data-oc-target=\"#contact-list\">
              <input type=\"hidden\" name=\"b2b_contact_id\" value=\"0\"/>
              <div class=\"row mb-3 required\">
                <label for=\"input-label\" class=\"col-sm-3 col-form-label\">";
        // line 42
        yield ($context["entry_label"] ?? null);
        yield "</label>
                <div class=\"col-sm-9\">
                  <input type=\"text\" name=\"label\" value=\"\" placeholder=\"";
        // line 44
        yield ($context["entry_label"] ?? null);
        yield "\" id=\"input-label\" class=\"form-control\"/>
                  <div class=\"form-text\">";
        // line 45
        yield ($context["help_label"] ?? null);
        yield "</div>
                  <div id=\"error-label\" class=\"invalid-feedback\"></div>
                </div>
              </div>
              <div class=\"row mb-3\">
                <label for=\"input-note\" class=\"col-sm-3 col-form-label\">";
        // line 50
        yield ($context["entry_note"] ?? null);
        yield "</label>
                <div class=\"col-sm-9\">
                  <input type=\"text\" name=\"note\" value=\"\" placeholder=\"";
        // line 52
        yield ($context["entry_note"] ?? null);
        yield "\" id=\"input-note\" class=\"form-control\"/>
                  <div class=\"form-text\">";
        // line 53
        yield ($context["help_note"] ?? null);
        yield "</div>
                </div>
              </div>
              <div class=\"row mb-3 required\">
                <label for=\"input-contact-details\" class=\"col-sm-3 col-form-label\">";
        // line 57
        yield ($context["entry_contact_details"] ?? null);
        yield "</label>
                <div class=\"col-sm-9\">
                  <textarea name=\"contact_details\" rows=\"10\" placeholder=\"";
        // line 59
        yield ($context["entry_contact_details"] ?? null);
        yield "\" id=\"input-contact-details\" class=\"form-control\"></textarea>
                  <div class=\"form-text\">";
        // line 60
        yield ($context["help_contact_details"] ?? null);
        yield "</div>
                  <div id=\"error-contact-details\" class=\"invalid-feedback\"></div>
                </div>
              </div>
              <div class=\"row mb-3\">
                <label for=\"input-sort-order\" class=\"col-sm-3 col-form-label\">";
        // line 65
        yield ($context["entry_sort_order"] ?? null);
        yield "</label>
                <div class=\"col-sm-9\">
                  <input type=\"number\" name=\"sort_order\" value=\"0\" placeholder=\"";
        // line 67
        yield ($context["entry_sort_order"] ?? null);
        yield "\" id=\"input-sort-order\" class=\"form-control\"/>
                </div>
              </div>
              <div class=\"row mb-3\">
                <label class=\"col-sm-3 col-form-label\">";
        // line 71
        yield ($context["entry_status"] ?? null);
        yield "</label>
                <div class=\"col-sm-9\">
                  <div class=\"form-check form-switch form-switch-lg\">
                    <input type=\"hidden\" name=\"status\" value=\"0\"/>
                    <input type=\"checkbox\" name=\"status\" value=\"1\" id=\"input-contact-status\" class=\"form-check-input\" checked/>
                  </div>
                </div>
              </div>
              <div class=\"text-end\">
                <button type=\"button\" id=\"button-contact-cancel\" class=\"btn btn-light\"><i class=\"fa-solid fa-rotate-left\"></i> ";
        // line 80
        yield ($context["button_cancel"] ?? null);
        yield "</button>
                <button type=\"submit\" class=\"btn btn-primary\"><i class=\"fa-solid fa-floppy-disk\"></i> ";
        // line 81
        yield ($context["button_save"] ?? null);
        yield "</button>
              </div>
            </form>
          </div>
        </div>
      </div>
      <div class=\"col-lg-7\">
        <div class=\"card\">
          <div class=\"card-header\"><i class=\"fa-solid fa-list\"></i> ";
        // line 89
        yield ($context["text_contact"] ?? null);
        yield "</div>
          <div class=\"card-body\">
            <div id=\"contact-list\">";
        // line 91
        yield ($context["list"] ?? null);
        yield "</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<script type=\"text/javascript\"><!--
var b2bListUrl = '";
        // line 99
        yield ($context["contact_list"] ?? null);
        yield "'.replaceAll('&amp;', '&');
var b2bGetUrl = '";
        // line 100
        yield ($context["contact_get"] ?? null);
        yield "'.replaceAll('&amp;', '&');
var b2bDeleteUrl = '";
        // line 101
        yield ($context["contact_delete"] ?? null);
        yield "'.replaceAll('&amp;', '&');

function b2bResetForm() {
    var form = \$('#form-contact');

    form.find('input[name=\\'b2b_contact_id\\']').val(0);
    form.find('input[name=\\'label\\']').val('');
    form.find('input[name=\\'note\\']').val('');
    form.find('textarea[name=\\'contact_details\\']').val('');
    form.find('input[name=\\'sort_order\\']').val(0);
    form.find('.is-invalid').removeClass('is-invalid');
    form.find('.invalid-feedback').removeClass('d-block').html('');

    \$('#input-contact-status').prop('checked', true);
    \$('#contact-form-title').html('";
        // line 115
        yield ($context["text_add"] ?? null);
        yield "');
}

function b2bAlert(type, message) {
    \$('#alert').prepend('<div class=\"alert alert-' + type + ' alert-dismissible\"><i class=\"fa-solid fa-circle-' + (type == 'success' ? 'check' : 'exclamation') + '\"></i> ' + message + ' <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\"></button></div>');
}

\$('#button-contact-cancel').on('click', function() {
    b2bResetForm();
});

// The list itself is refreshed by data-oc-load, this only clears the form.
\$(document).ajaxSuccess(function(event, xhr, settings) {
    if (settings.url && settings.url.indexOf('b2b_contact.saveContact') !== -1 && xhr.responseJSON && xhr.responseJSON['success']) {
        b2bResetForm();
    }
});

\$('#contact-list').on('click', '.b2b-edit', function(e) {
    e.preventDefault();

    \$.ajax({
        url: b2bGetUrl + '&b2b_contact_id=' + \$(this).attr('data-id'),
        dataType: 'json',
        success: function(json) {
            \$('.alert-dismissible').remove();

            if (json['error']) {
                b2bAlert('danger', json['error']);

                return;
            }

            var form = \$('#form-contact');

            form.find('input[name=\\'b2b_contact_id\\']').val(json['contact']['b2b_contact_id']);
            form.find('input[name=\\'label\\']').val(json['contact']['label']);
            form.find('input[name=\\'note\\']').val(json['contact']['note']);
            form.find('textarea[name=\\'contact_details\\']').val(json['contact']['contact_details']);
            form.find('input[name=\\'sort_order\\']').val(json['contact']['sort_order']);
            form.find('.is-invalid').removeClass('is-invalid');
            form.find('.invalid-feedback').removeClass('d-block').html('');

            \$('#input-contact-status').prop('checked', json['contact']['status'] == 1);
            \$('#contact-form-title').html('";
        // line 159
        yield ($context["text_edit"] ?? null);
        yield "');
        },
        error: function(xhr) {
            console.log(xhr.responseText);
        }
    });
});

\$('#contact-list').on('click', '.b2b-delete', function(e) {
    e.preventDefault();

    if (!confirm('";
        // line 170
        yield ($context["text_confirm"] ?? null);
        yield "')) {
        return;
    }

    \$.ajax({
        url: b2bDeleteUrl,
        type: 'post',
        data: {'b2b_contact_id': \$(this).attr('data-id')},
        dataType: 'json',
        success: function(json) {
            \$('.alert-dismissible').remove();

            if (json['error']) {
                b2bAlert('danger', json['error']);
            }

            if (json['success']) {
                b2bAlert('success', json['success']);

                b2bResetForm();

                \$('#contact-list').load(b2bListUrl);
            }
        },
        error: function(xhr) {
            console.log(xhr.responseText);
        }
    });
});

\$('#contact-list').on('click', '.pagination a', function(e) {
    e.preventDefault();

    \$('#contact-list').load(\$(this).attr('href'));
});
//--></script>
";
        // line 206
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
        return "extension/b2b_contact/admin/view/template/module/b2b_contact.twig";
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
        return array (  366 => 206,  327 => 170,  313 => 159,  266 => 115,  249 => 101,  245 => 100,  241 => 99,  230 => 91,  225 => 89,  214 => 81,  210 => 80,  198 => 71,  191 => 67,  186 => 65,  178 => 60,  174 => 59,  169 => 57,  162 => 53,  158 => 52,  153 => 50,  145 => 45,  141 => 44,  136 => 42,  128 => 39,  123 => 37,  108 => 27,  101 => 23,  96 => 21,  91 => 19,  84 => 14,  73 => 12,  69 => 11,  64 => 9,  58 => 8,  54 => 7,  46 => 2,  42 => 1,);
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
                <input type=\"hidden\" name=\"module_b2b_contact_status\" value=\"0\"/>
                <input type=\"checkbox\" name=\"module_b2b_contact_status\" value=\"1\" id=\"input-status\" class=\"form-check-input\"{% if module_b2b_contact_status %} checked{% endif %}/>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
    <div class=\"row\">
      <div class=\"col-lg-5\">
        <div class=\"card mb-3\">
          <div class=\"card-header\"><i class=\"fa-solid fa-address-book\"></i> <span id=\"contact-form-title\">{{ text_add }}</span></div>
          <div class=\"card-body\">
            <form id=\"form-contact\" action=\"{{ contact_save }}\" method=\"post\" data-oc-toggle=\"ajax\" data-oc-load=\"{{ contact_list }}\" data-oc-target=\"#contact-list\">
              <input type=\"hidden\" name=\"b2b_contact_id\" value=\"0\"/>
              <div class=\"row mb-3 required\">
                <label for=\"input-label\" class=\"col-sm-3 col-form-label\">{{ entry_label }}</label>
                <div class=\"col-sm-9\">
                  <input type=\"text\" name=\"label\" value=\"\" placeholder=\"{{ entry_label }}\" id=\"input-label\" class=\"form-control\"/>
                  <div class=\"form-text\">{{ help_label }}</div>
                  <div id=\"error-label\" class=\"invalid-feedback\"></div>
                </div>
              </div>
              <div class=\"row mb-3\">
                <label for=\"input-note\" class=\"col-sm-3 col-form-label\">{{ entry_note }}</label>
                <div class=\"col-sm-9\">
                  <input type=\"text\" name=\"note\" value=\"\" placeholder=\"{{ entry_note }}\" id=\"input-note\" class=\"form-control\"/>
                  <div class=\"form-text\">{{ help_note }}</div>
                </div>
              </div>
              <div class=\"row mb-3 required\">
                <label for=\"input-contact-details\" class=\"col-sm-3 col-form-label\">{{ entry_contact_details }}</label>
                <div class=\"col-sm-9\">
                  <textarea name=\"contact_details\" rows=\"10\" placeholder=\"{{ entry_contact_details }}\" id=\"input-contact-details\" class=\"form-control\"></textarea>
                  <div class=\"form-text\">{{ help_contact_details }}</div>
                  <div id=\"error-contact-details\" class=\"invalid-feedback\"></div>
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
                    <input type=\"checkbox\" name=\"status\" value=\"1\" id=\"input-contact-status\" class=\"form-check-input\" checked/>
                  </div>
                </div>
              </div>
              <div class=\"text-end\">
                <button type=\"button\" id=\"button-contact-cancel\" class=\"btn btn-light\"><i class=\"fa-solid fa-rotate-left\"></i> {{ button_cancel }}</button>
                <button type=\"submit\" class=\"btn btn-primary\"><i class=\"fa-solid fa-floppy-disk\"></i> {{ button_save }}</button>
              </div>
            </form>
          </div>
        </div>
      </div>
      <div class=\"col-lg-7\">
        <div class=\"card\">
          <div class=\"card-header\"><i class=\"fa-solid fa-list\"></i> {{ text_contact }}</div>
          <div class=\"card-body\">
            <div id=\"contact-list\">{{ list }}</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<script type=\"text/javascript\"><!--
var b2bListUrl = '{{ contact_list }}'.replaceAll('&amp;', '&');
var b2bGetUrl = '{{ contact_get }}'.replaceAll('&amp;', '&');
var b2bDeleteUrl = '{{ contact_delete }}'.replaceAll('&amp;', '&');

function b2bResetForm() {
    var form = \$('#form-contact');

    form.find('input[name=\\'b2b_contact_id\\']').val(0);
    form.find('input[name=\\'label\\']').val('');
    form.find('input[name=\\'note\\']').val('');
    form.find('textarea[name=\\'contact_details\\']').val('');
    form.find('input[name=\\'sort_order\\']').val(0);
    form.find('.is-invalid').removeClass('is-invalid');
    form.find('.invalid-feedback').removeClass('d-block').html('');

    \$('#input-contact-status').prop('checked', true);
    \$('#contact-form-title').html('{{ text_add }}');
}

function b2bAlert(type, message) {
    \$('#alert').prepend('<div class=\"alert alert-' + type + ' alert-dismissible\"><i class=\"fa-solid fa-circle-' + (type == 'success' ? 'check' : 'exclamation') + '\"></i> ' + message + ' <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\"></button></div>');
}

\$('#button-contact-cancel').on('click', function() {
    b2bResetForm();
});

// The list itself is refreshed by data-oc-load, this only clears the form.
\$(document).ajaxSuccess(function(event, xhr, settings) {
    if (settings.url && settings.url.indexOf('b2b_contact.saveContact') !== -1 && xhr.responseJSON && xhr.responseJSON['success']) {
        b2bResetForm();
    }
});

\$('#contact-list').on('click', '.b2b-edit', function(e) {
    e.preventDefault();

    \$.ajax({
        url: b2bGetUrl + '&b2b_contact_id=' + \$(this).attr('data-id'),
        dataType: 'json',
        success: function(json) {
            \$('.alert-dismissible').remove();

            if (json['error']) {
                b2bAlert('danger', json['error']);

                return;
            }

            var form = \$('#form-contact');

            form.find('input[name=\\'b2b_contact_id\\']').val(json['contact']['b2b_contact_id']);
            form.find('input[name=\\'label\\']').val(json['contact']['label']);
            form.find('input[name=\\'note\\']').val(json['contact']['note']);
            form.find('textarea[name=\\'contact_details\\']').val(json['contact']['contact_details']);
            form.find('input[name=\\'sort_order\\']').val(json['contact']['sort_order']);
            form.find('.is-invalid').removeClass('is-invalid');
            form.find('.invalid-feedback').removeClass('d-block').html('');

            \$('#input-contact-status').prop('checked', json['contact']['status'] == 1);
            \$('#contact-form-title').html('{{ text_edit }}');
        },
        error: function(xhr) {
            console.log(xhr.responseText);
        }
    });
});

\$('#contact-list').on('click', '.b2b-delete', function(e) {
    e.preventDefault();

    if (!confirm('{{ text_confirm }}')) {
        return;
    }

    \$.ajax({
        url: b2bDeleteUrl,
        type: 'post',
        data: {'b2b_contact_id': \$(this).attr('data-id')},
        dataType: 'json',
        success: function(json) {
            \$('.alert-dismissible').remove();

            if (json['error']) {
                b2bAlert('danger', json['error']);
            }

            if (json['success']) {
                b2bAlert('success', json['success']);

                b2bResetForm();

                \$('#contact-list').load(b2bListUrl);
            }
        },
        error: function(xhr) {
            console.log(xhr.responseText);
        }
    });
});

\$('#contact-list').on('click', '.pagination a', function(e) {
    e.preventDefault();

    \$('#contact-list').load(\$(this).attr('href'));
});
//--></script>
{{ footer }}
", "extension/b2b_contact/admin/view/template/module/b2b_contact.twig", "D:\\XAMPP\\htdocs\\final-demo\\extension\\b2b_contact\\admin\\view\\template\\module\\b2b_contact.twig");
    }
}
