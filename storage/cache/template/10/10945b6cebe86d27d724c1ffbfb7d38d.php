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

/* extension/admin_tweaks/admin/view/template/module/admin_tweaks.twig */
class __TwigTemplate_3dbedb0625c30a8a2354104bab8758a6 extends Template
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
        <button type=\"submit\" form=\"form-module\" data-bs-toggle=\"tooltip\" title=\"";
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
    <form id=\"form-module\" action=\"";
        // line 18
        yield ($context["save"] ?? null);
        yield "\" method=\"post\" data-oc-toggle=\"ajax\">
      <div class=\"card mb-3\">
        <div class=\"card-header\"><i class=\"fa-solid fa-pencil\"></i> ";
        // line 20
        yield ($context["text_edit"] ?? null);
        yield "</div>
        <div class=\"card-body\">
          <p>";
        // line 22
        yield ($context["text_description"] ?? null);
        yield "</p>
          <div class=\"row\">
            <label for=\"input-status\" class=\"col-sm-2 col-form-label\">";
        // line 24
        yield ($context["entry_status"] ?? null);
        yield "</label>
            <div class=\"col-sm-10\">
              <div class=\"form-check form-switch form-switch-lg\">
                <input type=\"hidden\" name=\"module_admin_tweaks_status\" value=\"0\"/>
                <input type=\"checkbox\" name=\"module_admin_tweaks_status\" value=\"1\" id=\"input-status\" class=\"form-check-input\"";
        // line 28
        if (($context["module_admin_tweaks_status"] ?? null)) {
            yield " checked";
        }
        yield "/>
              </div>
              <div class=\"form-text\">";
        // line 30
        yield ($context["help_status"] ?? null);
        yield "</div>
            </div>
          </div>
        </div>
      </div>
      ";
        // line 35
        if (($context["groups"] ?? null)) {
            // line 36
            yield "        <div class=\"row\">
          <div class=\"col-md-3 col-lg-2 mb-3\">
            <div class=\"nav flex-column nav-pills\" role=\"tablist\">
              ";
            // line 39
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["groups"] ?? null));
            $context['loop'] = [
              'parent' => $context['_parent'],
              'index0' => 0,
              'index'  => 1,
              'first'  => true,
            ];
            if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
                $length = count($context['_seq']);
                $context['loop']['revindex0'] = $length - 1;
                $context['loop']['revindex'] = $length;
                $context['loop']['length'] = $length;
                $context['loop']['last'] = 1 === $length;
            }
            foreach ($context['_seq'] as $context["_key"] => $context["group"]) {
                // line 40
                yield "                <a href=\"#tab-group-";
                yield CoreExtension::getAttribute($this->env, $this->source, $context["group"], "code", [], "any", false, false, false, 40);
                yield "\" data-bs-toggle=\"pill\" role=\"tab\" class=\"nav-link";
                if (CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "first", [], "any", false, false, false, 40)) {
                    yield " active";
                }
                yield "\">";
                yield CoreExtension::getAttribute($this->env, $this->source, $context["group"], "name", [], "any", false, false, false, 40);
                yield " <span class=\"badge bg-secondary float-end\">";
                yield Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["group"], "tweaks", [], "any", false, false, false, 40));
                yield "</span></a>
              ";
                ++$context['loop']['index0'];
                ++$context['loop']['index'];
                $context['loop']['first'] = false;
                if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                    --$context['loop']['revindex0'];
                    --$context['loop']['revindex'];
                    $context['loop']['last'] = 0 === $context['loop']['revindex0'];
                }
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['group'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 42
            yield "            </div>
          </div>
          <div class=\"col-md-9 col-lg-10\">
            <div class=\"tab-content\">
              ";
            // line 46
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["groups"] ?? null));
            $context['loop'] = [
              'parent' => $context['_parent'],
              'index0' => 0,
              'index'  => 1,
              'first'  => true,
            ];
            if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
                $length = count($context['_seq']);
                $context['loop']['revindex0'] = $length - 1;
                $context['loop']['revindex'] = $length;
                $context['loop']['length'] = $length;
                $context['loop']['last'] = 1 === $length;
            }
            foreach ($context['_seq'] as $context["_key"] => $context["group"]) {
                // line 47
                yield "                <div id=\"tab-group-";
                yield CoreExtension::getAttribute($this->env, $this->source, $context["group"], "code", [], "any", false, false, false, 47);
                yield "\" role=\"tabpanel\" class=\"tab-pane fade";
                if (CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "first", [], "any", false, false, false, 47)) {
                    yield " show active";
                }
                yield "\">
                  ";
                // line 48
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["group"], "tweaks", [], "any", false, false, false, 48));
                foreach ($context['_seq'] as $context["_key"] => $context["tweak"]) {
                    // line 49
                    yield "                    <div class=\"card mb-3\">
                      <div class=\"card-header d-flex align-items-center\">
                        <div class=\"me-auto\"><strong>";
                    // line 51
                    yield CoreExtension::getAttribute($this->env, $this->source, $context["tweak"], "title", [], "any", false, false, false, 51);
                    yield "</strong>";
                    if (CoreExtension::getAttribute($this->env, $this->source, $context["tweak"], "version", [], "any", false, false, false, 51)) {
                        yield " <small class=\"text-muted\">";
                        yield Twig\Extension\CoreExtension::sprintf(($context["text_version"] ?? null), CoreExtension::getAttribute($this->env, $this->source, $context["tweak"], "version", [], "any", false, false, false, 51));
                        yield "</small>";
                    }
                    yield "</div>
                        <div class=\"form-check form-switch mb-0\">
                          <input type=\"hidden\" name=\"tweaks[";
                    // line 53
                    yield CoreExtension::getAttribute($this->env, $this->source, $context["tweak"], "id", [], "any", false, false, false, 53);
                    yield "][status]\" value=\"0\"/>
                          <input type=\"checkbox\" name=\"tweaks[";
                    // line 54
                    yield CoreExtension::getAttribute($this->env, $this->source, $context["tweak"], "id", [], "any", false, false, false, 54);
                    yield "][status]\" value=\"1\" id=\"input-tweak-";
                    yield CoreExtension::getAttribute($this->env, $this->source, $context["tweak"], "id", [], "any", false, false, false, 54);
                    yield "\" class=\"form-check-input\"";
                    if (CoreExtension::getAttribute($this->env, $this->source, $context["tweak"], "status", [], "any", false, false, false, 54)) {
                        yield " checked";
                    }
                    yield "/>
                          <label for=\"input-tweak-";
                    // line 55
                    yield CoreExtension::getAttribute($this->env, $this->source, $context["tweak"], "id", [], "any", false, false, false, 55);
                    yield "\" class=\"form-check-label\">";
                    yield ($context["entry_tweak"] ?? null);
                    yield "</label>
                        </div>
                      </div>
                      <div class=\"card-body\">
                        ";
                    // line 59
                    if (CoreExtension::getAttribute($this->env, $this->source, $context["tweak"], "description", [], "any", false, false, false, 59)) {
                        yield "<p class=\"text-muted\">";
                        yield CoreExtension::getAttribute($this->env, $this->source, $context["tweak"], "description", [], "any", false, false, false, 59);
                        yield "</p>";
                    }
                    // line 60
                    yield "                        ";
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["tweak"], "fields", [], "any", false, false, false, 60));
                    foreach ($context['_seq'] as $context["_key"] => $context["field"]) {
                        yield $context["field"];
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_key'], $context['field'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 61
                    yield "                      </div>
                    </div>
                  ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['tweak'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 64
                yield "                </div>
              ";
                ++$context['loop']['index0'];
                ++$context['loop']['index'];
                $context['loop']['first'] = false;
                if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                    --$context['loop']['revindex0'];
                    --$context['loop']['revindex'];
                    $context['loop']['last'] = 0 === $context['loop']['revindex0'];
                }
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['group'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 66
            yield "            </div>
          </div>
        </div>
      ";
        } else {
            // line 70
            yield "        <div class=\"alert alert-info\">";
            yield ($context["text_no_tweaks"] ?? null);
            yield "</div>
      ";
        }
        // line 72
        yield "    </form>
  </div>
</div>
";
        // line 75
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
        return "extension/admin_tweaks/admin/view/template/module/admin_tweaks.twig";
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
        return array (  304 => 75,  299 => 72,  293 => 70,  287 => 66,  272 => 64,  264 => 61,  254 => 60,  248 => 59,  239 => 55,  229 => 54,  225 => 53,  214 => 51,  210 => 49,  206 => 48,  197 => 47,  180 => 46,  174 => 42,  149 => 40,  132 => 39,  127 => 36,  125 => 35,  117 => 30,  110 => 28,  103 => 24,  98 => 22,  93 => 20,  88 => 18,  82 => 14,  71 => 12,  67 => 11,  62 => 9,  55 => 7,  51 => 6,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{{ header }}{{ column_left }}
<div id=\"content\">
  <div class=\"page-header\">
    <div class=\"container-fluid\">
      <div class=\"float-end\">
        <button type=\"submit\" form=\"form-module\" data-bs-toggle=\"tooltip\" title=\"{{ button_save }}\" class=\"btn btn-primary\"><i class=\"fa-solid fa-floppy-disk\"></i></button>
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
    <form id=\"form-module\" action=\"{{ save }}\" method=\"post\" data-oc-toggle=\"ajax\">
      <div class=\"card mb-3\">
        <div class=\"card-header\"><i class=\"fa-solid fa-pencil\"></i> {{ text_edit }}</div>
        <div class=\"card-body\">
          <p>{{ text_description }}</p>
          <div class=\"row\">
            <label for=\"input-status\" class=\"col-sm-2 col-form-label\">{{ entry_status }}</label>
            <div class=\"col-sm-10\">
              <div class=\"form-check form-switch form-switch-lg\">
                <input type=\"hidden\" name=\"module_admin_tweaks_status\" value=\"0\"/>
                <input type=\"checkbox\" name=\"module_admin_tweaks_status\" value=\"1\" id=\"input-status\" class=\"form-check-input\"{% if module_admin_tweaks_status %} checked{% endif %}/>
              </div>
              <div class=\"form-text\">{{ help_status }}</div>
            </div>
          </div>
        </div>
      </div>
      {% if groups %}
        <div class=\"row\">
          <div class=\"col-md-3 col-lg-2 mb-3\">
            <div class=\"nav flex-column nav-pills\" role=\"tablist\">
              {% for group in groups %}
                <a href=\"#tab-group-{{ group.code }}\" data-bs-toggle=\"pill\" role=\"tab\" class=\"nav-link{% if loop.first %} active{% endif %}\">{{ group.name }} <span class=\"badge bg-secondary float-end\">{{ group.tweaks|length }}</span></a>
              {% endfor %}
            </div>
          </div>
          <div class=\"col-md-9 col-lg-10\">
            <div class=\"tab-content\">
              {% for group in groups %}
                <div id=\"tab-group-{{ group.code }}\" role=\"tabpanel\" class=\"tab-pane fade{% if loop.first %} show active{% endif %}\">
                  {% for tweak in group.tweaks %}
                    <div class=\"card mb-3\">
                      <div class=\"card-header d-flex align-items-center\">
                        <div class=\"me-auto\"><strong>{{ tweak.title }}</strong>{% if tweak.version %} <small class=\"text-muted\">{{ text_version|format(tweak.version) }}</small>{% endif %}</div>
                        <div class=\"form-check form-switch mb-0\">
                          <input type=\"hidden\" name=\"tweaks[{{ tweak.id }}][status]\" value=\"0\"/>
                          <input type=\"checkbox\" name=\"tweaks[{{ tweak.id }}][status]\" value=\"1\" id=\"input-tweak-{{ tweak.id }}\" class=\"form-check-input\"{% if tweak.status %} checked{% endif %}/>
                          <label for=\"input-tweak-{{ tweak.id }}\" class=\"form-check-label\">{{ entry_tweak }}</label>
                        </div>
                      </div>
                      <div class=\"card-body\">
                        {% if tweak.description %}<p class=\"text-muted\">{{ tweak.description }}</p>{% endif %}
                        {% for field in tweak.fields %}{{ field }}{% endfor %}
                      </div>
                    </div>
                  {% endfor %}
                </div>
              {% endfor %}
            </div>
          </div>
        </div>
      {% else %}
        <div class=\"alert alert-info\">{{ text_no_tweaks }}</div>
      {% endif %}
    </form>
  </div>
</div>
{{ footer }}
", "extension/admin_tweaks/admin/view/template/module/admin_tweaks.twig", "D:\\XAMPP\\htdocs\\final-demo\\extension\\admin_tweaks\\admin\\view\\template\\module\\admin_tweaks.twig");
    }
}
