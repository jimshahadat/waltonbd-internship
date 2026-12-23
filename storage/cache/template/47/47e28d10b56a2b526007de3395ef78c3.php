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

/* wadmin/view/template/user/user_list.twig */
class __TwigTemplate_7cd0bb9ae1896dcc402fc135a992386b extends Template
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
        yield "<form id=\"form-user\" method=\"post\" data-oc-toggle=\"ajax\" data-oc-load=\"";
        yield ($context["action"] ?? null);
        yield "\" data-oc-target=\"#user\">
  <div class=\"table-responsive\">
    <table class=\"table table-bordered table-hover\">
      <thead>
        <tr>
          <th class=\"text-center\" style=\"width: 1px;\"><input type=\"checkbox\" onclick=\"\$('input[name*=\\'selected\\']').prop('checked', \$(this).prop('checked'));\" class=\"form-check-input\"/></th>
          <th><a href=\"";
        // line 7
        yield ($context["sort_username"] ?? null);
        yield "\"";
        if ((($context["sort"] ?? null) == "username")) {
            yield " class=\"";
            yield Twig\Extension\CoreExtension::lower($this->env->getCharset(), ($context["order"] ?? null));
            yield "\"";
        }
        yield ">";
        yield ($context["column_username"] ?? null);
        yield "</a></th>
          <th><a href=\"";
        // line 8
        yield ($context["sort_name"] ?? null);
        yield "\"";
        if ((($context["sort"] ?? null) == "name")) {
            yield " class=\"";
            yield Twig\Extension\CoreExtension::lower($this->env->getCharset(), ($context["order"] ?? null));
            yield "\"";
        }
        yield ">";
        yield ($context["column_name"] ?? null);
        yield "</a></th>
          <th><a href=\"";
        // line 9
        yield ($context["sort_email"] ?? null);
        yield "\"";
        if ((($context["sort"] ?? null) == "u.email")) {
            yield " class=\"";
            yield Twig\Extension\CoreExtension::lower($this->env->getCharset(), ($context["order"] ?? null));
            yield "\"";
        }
        yield ">";
        yield ($context["column_email"] ?? null);
        yield "</a></th>
          <th><a href=\"";
        // line 10
        yield ($context["sort_user_group"] ?? null);
        yield "\"";
        if ((($context["sort"] ?? null) == "user_group")) {
            yield " class=\"";
            yield Twig\Extension\CoreExtension::lower($this->env->getCharset(), ($context["order"] ?? null));
            yield "\"";
        }
        yield ">";
        yield ($context["column_user_group"] ?? null);
        yield "</a></th><th class=\"text-center\">";
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["at_user_status"] ?? null), "column_status", [], "any", false, false, false, 10);
        yield "</th>
          <th class=\"d-none d-lg-table-cell\"><a href=\"";
        // line 11
        yield ($context["sort_date_added"] ?? null);
        yield "\"";
        if ((($context["sort"] ?? null) == "u.date_added")) {
            yield " class=\"";
            yield Twig\Extension\CoreExtension::lower($this->env->getCharset(), ($context["order"] ?? null));
            yield "\"";
        }
        yield ">";
        yield ($context["column_date_added"] ?? null);
        yield "</a></th>
          <th class=\"text-end\">";
        // line 12
        yield ($context["column_action"] ?? null);
        yield "</th>
        </tr>
      </thead>
      <tbody>
        ";
        // line 16
        if (($context["users"] ?? null)) {
            // line 17
            yield "          ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["users"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["user"]) {
                // line 18
                yield "            <tr";
                if ( !CoreExtension::getAttribute($this->env, $this->source, $context["user"], "status", [], "any", false, false, false, 18)) {
                    yield " class=\"table-active opacity-50\"";
                }
                yield ">
              <td class=\"text-center\"><input type=\"checkbox\" name=\"selected[]\" value=\"";
                // line 19
                yield CoreExtension::getAttribute($this->env, $this->source, $context["user"], "user_id", [], "any", false, false, false, 19);
                yield "\" class=\"form-check-input\"/></td>
              <td>";
                // line 20
                yield CoreExtension::getAttribute($this->env, $this->source, $context["user"], "username", [], "any", false, false, false, 20);
                yield "</td>
              <td>";
                // line 21
                yield CoreExtension::getAttribute($this->env, $this->source, $context["user"], "name", [], "any", false, false, false, 21);
                yield "</td>
              <td>";
                // line 22
                yield CoreExtension::getAttribute($this->env, $this->source, $context["user"], "email", [], "any", false, false, false, 22);
                yield "</td>
              <td>";
                // line 23
                yield CoreExtension::getAttribute($this->env, $this->source, $context["user"], "user_group", [], "any", false, false, false, 23);
                yield "</td><td class=\"text-center\">";
                if ((CoreExtension::getAttribute($this->env, $this->source, ($context["at_user_status"] ?? null), "display", [], "any", false, false, false, 23) == "switch")) {
                    yield "<div class=\"form-check form-switch d-inline-block mb-0\"><input type=\"checkbox\" class=\"form-check-input at-user-status-toggle\" data-user-id=\"";
                    yield CoreExtension::getAttribute($this->env, $this->source, $context["user"], "user_id", [], "any", false, false, false, 23);
                    yield "\"";
                    if (CoreExtension::getAttribute($this->env, $this->source, $context["user"], "status", [], "any", false, false, false, 23)) {
                        yield " checked";
                    }
                    if (( !CoreExtension::getAttribute($this->env, $this->source, ($context["at_user_status"] ?? null), "can_toggle", [], "any", false, false, false, 23) || (CoreExtension::getAttribute($this->env, $this->source, $context["user"], "user_id", [], "any", false, false, false, 23) == CoreExtension::getAttribute($this->env, $this->source, ($context["at_user_status"] ?? null), "self_id", [], "any", false, false, false, 23)))) {
                        yield " disabled";
                    }
                    yield "/></div>";
                } elseif (CoreExtension::getAttribute($this->env, $this->source, $context["user"], "status", [], "any", false, false, false, 23)) {
                    yield "<span class=\"badge bg-success\">";
                    yield CoreExtension::getAttribute($this->env, $this->source, ($context["at_user_status"] ?? null), "text_enabled", [], "any", false, false, false, 23);
                    yield "</span>";
                } else {
                    yield "<span class=\"badge bg-secondary\">";
                    yield CoreExtension::getAttribute($this->env, $this->source, ($context["at_user_status"] ?? null), "text_disabled", [], "any", false, false, false, 23);
                    yield "</span>";
                }
                yield "</td>
              <td class=\"d-none d-lg-table-cell\">";
                // line 24
                yield CoreExtension::getAttribute($this->env, $this->source, $context["user"], "date_added", [], "any", false, false, false, 24);
                yield "</td>
              <td class=\"text-end\"><a href=\"";
                // line 25
                yield CoreExtension::getAttribute($this->env, $this->source, $context["user"], "edit", [], "any", false, false, false, 25);
                yield "\" data-bs-toggle=\"tooltip\" title=\"";
                yield ($context["button_edit"] ?? null);
                yield "\" class=\"btn btn-primary\"><i class=\"fa-solid fa-pencil\"></i></a></td>
            </tr>
          ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['user'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 28
            yield "        ";
        } else {
            // line 29
            yield "          <tr>
            <td class=\"text-center\" colspan=\"5\">";
            // line 30
            yield ($context["text_no_results"] ?? null);
            yield "</td>
          </tr>
        ";
        }
        // line 33
        yield "      </tbody>
    </table>
  </div>
  <div class=\"row\">
    <div class=\"col-sm-6 text-start\">";
        // line 37
        yield ($context["pagination"] ?? null);
        yield "</div>
    <div class=\"col-sm-6 text-end\">";
        // line 38
        yield ($context["results"] ?? null);
        yield "</div>
  </div>
</form><script type=\"text/javascript\"><!--
\$(document).off('change.atUserStatus').on('change.atUserStatus', '.at-user-status-toggle', function() {
    var element = \$(this);
    var status = element.prop('checked') ? 1 : 0;

    \$.ajax({
        url: '";
        // line 46
        yield CoreExtension::getAttribute($this->env, $this->source, ($context["at_user_status"] ?? null), "toggle_url", [], "any", false, false, false, 46);
        yield "',
        type: 'post',
        data: {user_id: element.attr('data-user-id'), status: status},
        dataType: 'json',
        beforeSend: function() {
            element.prop('disabled', true);
        },
        complete: function() {
            element.prop('disabled', false);
        },
        success: function(json) {
            \$('.alert-dismissible').remove();

            if (json['error']) {
                element.prop('checked', !status);

                \$('#alert').prepend('<div class=\"alert alert-danger alert-dismissible\"><i class=\"fa-solid fa-circle-exclamation\"></i> ' + json['error'] + ' <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\"></button></div>');
            }

            if (json['success']) {
                element.closest('tr').toggleClass('table-active opacity-50', !json['status']);

                \$('#alert').prepend('<div class=\"alert alert-success alert-dismissible\"><i class=\"fa-solid fa-circle-check\"></i> ' + json['success'] + ' <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\"></button></div>');
            }
        },
        error: function(xhr, ajaxOptions, thrownError) {
            element.prop('checked', !status);

            console.log(thrownError + \"\\r\\n\" + xhr.statusText + \"\\r\\n\" + xhr.responseText);
        }
    });
});
//--></script>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "wadmin/view/template/user/user_list.twig";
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
        return array (  224 => 46,  213 => 38,  209 => 37,  203 => 33,  197 => 30,  194 => 29,  191 => 28,  180 => 25,  176 => 24,  151 => 23,  147 => 22,  143 => 21,  139 => 20,  135 => 19,  128 => 18,  123 => 17,  121 => 16,  114 => 12,  102 => 11,  88 => 10,  76 => 9,  64 => 8,  52 => 7,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<form id=\"form-user\" method=\"post\" data-oc-toggle=\"ajax\" data-oc-load=\"{{ action }}\" data-oc-target=\"#user\">
  <div class=\"table-responsive\">
    <table class=\"table table-bordered table-hover\">
      <thead>
        <tr>
          <th class=\"text-center\" style=\"width: 1px;\"><input type=\"checkbox\" onclick=\"\$('input[name*=\\'selected\\']').prop('checked', \$(this).prop('checked'));\" class=\"form-check-input\"/></th>
          <th><a href=\"{{ sort_username }}\"{% if sort == 'username' %} class=\"{{ order|lower }}\"{% endif %}>{{ column_username }}</a></th>
          <th><a href=\"{{ sort_name }}\"{% if sort == 'name' %} class=\"{{ order|lower }}\"{% endif %}>{{ column_name }}</a></th>
          <th><a href=\"{{ sort_email }}\"{% if sort == 'u.email' %} class=\"{{ order|lower }}\"{% endif %}>{{ column_email }}</a></th>
          <th><a href=\"{{ sort_user_group }}\"{% if sort == 'user_group' %} class=\"{{ order|lower }}\"{% endif %}>{{ column_user_group }}</a></th><th class=\"text-center\">{{ at_user_status.column_status }}</th>
          <th class=\"d-none d-lg-table-cell\"><a href=\"{{ sort_date_added }}\"{% if sort == 'u.date_added' %} class=\"{{ order|lower }}\"{% endif %}>{{ column_date_added }}</a></th>
          <th class=\"text-end\">{{ column_action }}</th>
        </tr>
      </thead>
      <tbody>
        {% if users %}
          {% for user in users %}
            <tr{% if not user.status %} class=\"table-active opacity-50\"{% endif %}>
              <td class=\"text-center\"><input type=\"checkbox\" name=\"selected[]\" value=\"{{ user.user_id }}\" class=\"form-check-input\"/></td>
              <td>{{ user.username }}</td>
              <td>{{ user.name }}</td>
              <td>{{ user.email }}</td>
              <td>{{ user.user_group }}</td><td class=\"text-center\">{% if at_user_status.display == 'switch' %}<div class=\"form-check form-switch d-inline-block mb-0\"><input type=\"checkbox\" class=\"form-check-input at-user-status-toggle\" data-user-id=\"{{ user.user_id }}\"{% if user.status %} checked{% endif %}{% if not at_user_status.can_toggle or user.user_id == at_user_status.self_id %} disabled{% endif %}/></div>{% elseif user.status %}<span class=\"badge bg-success\">{{ at_user_status.text_enabled }}</span>{% else %}<span class=\"badge bg-secondary\">{{ at_user_status.text_disabled }}</span>{% endif %}</td>
              <td class=\"d-none d-lg-table-cell\">{{ user.date_added }}</td>
              <td class=\"text-end\"><a href=\"{{ user.edit }}\" data-bs-toggle=\"tooltip\" title=\"{{ button_edit }}\" class=\"btn btn-primary\"><i class=\"fa-solid fa-pencil\"></i></a></td>
            </tr>
          {% endfor %}
        {% else %}
          <tr>
            <td class=\"text-center\" colspan=\"5\">{{ text_no_results }}</td>
          </tr>
        {% endif %}
      </tbody>
    </table>
  </div>
  <div class=\"row\">
    <div class=\"col-sm-6 text-start\">{{ pagination }}</div>
    <div class=\"col-sm-6 text-end\">{{ results }}</div>
  </div>
</form><script type=\"text/javascript\"><!--
\$(document).off('change.atUserStatus').on('change.atUserStatus', '.at-user-status-toggle', function() {
    var element = \$(this);
    var status = element.prop('checked') ? 1 : 0;

    \$.ajax({
        url: '{{ at_user_status.toggle_url }}',
        type: 'post',
        data: {user_id: element.attr('data-user-id'), status: status},
        dataType: 'json',
        beforeSend: function() {
            element.prop('disabled', true);
        },
        complete: function() {
            element.prop('disabled', false);
        },
        success: function(json) {
            \$('.alert-dismissible').remove();

            if (json['error']) {
                element.prop('checked', !status);

                \$('#alert').prepend('<div class=\"alert alert-danger alert-dismissible\"><i class=\"fa-solid fa-circle-exclamation\"></i> ' + json['error'] + ' <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\"></button></div>');
            }

            if (json['success']) {
                element.closest('tr').toggleClass('table-active opacity-50', !json['status']);

                \$('#alert').prepend('<div class=\"alert alert-success alert-dismissible\"><i class=\"fa-solid fa-circle-check\"></i> ' + json['success'] + ' <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\"></button></div>');
            }
        },
        error: function(xhr, ajaxOptions, thrownError) {
            element.prop('checked', !status);

            console.log(thrownError + \"\\r\\n\" + xhr.statusText + \"\\r\\n\" + xhr.responseText);
        }
    });
});
//--></script>
", "wadmin/view/template/user/user_list.twig", "");
    }
}
