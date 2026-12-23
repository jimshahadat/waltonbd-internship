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

/* extension/blueberry/catalog/view/template/information/information.twig */
class __TwigTemplate_c2fb780f0c85b8c5712be20e308cf16f extends Template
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
  <!-- Breadcrumb -->
  <section class=\"section-breadcrumb mb-[20px] max-[1199px]:mb-[15px] border-b border-solid border-[#eee] bg-[#f8f8fb]\">
      <div class=\"flex flex-wrap justify-between relative items-center mx-auto min-[1400px]:max-w-[1320px] min-[1200px]:max-w-[1140px] min-[992px]:max-w-[960px] min-[768px]:max-w-[720px] min-[576px]:max-w-[540px]\">
          <div class=\"flex flex-wrap w-full\">
              <div class=\"w-full px-[12px]\">
                  <div class=\"flex flex-wrap w-full bb-breadcrumb-inner m-0 py-[20px] items-center\">
                      <!-- Page Title -->
                      <div class=\"min-[768px]:w-[50%] w-full px-[12px]\">
                          <h2 class=\"bb-breadcrumb-title font-quicksand tracking-[0.03rem] leading-[1.2] text-[16px] font-bold text-[#3d4750] max-[767px]:text-center max-[767px]:mb-[10px]\">
                              ";
        // line 11
        yield ($context["heading_title"] ?? null);
        yield "
                          </h2>
                      </div>
                      <!-- Breadcrumb List -->
                      <div class=\"min-[768px]:w-[50%] w-full px-[12px]\">
                          <ul class=\"bb-breadcrumb-list mx-[-5px] flex justify-end max-[767px]:justify-center flex-wrap\">
                              <li class=\"bb-breadcrumb-item text-[14px] font-normal px-[5px]\"><a href=\"";
        // line 17
        yield ($context["base"] ?? null);
        yield "\" class=\"font-Poppins text-[14px] leading-[28px] tracking-[0.03rem] font-semibold text-[#686e7d]\"> <i class=\"ri-home-2-line\"></i> </a></li>
                              ";
        // line 18
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["breadcrumbs"] ?? null));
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
        foreach ($context['_seq'] as $context["_key"] => $context["breadcrumb"]) {
            // line 19
            yield "                                  ";
            if ( !CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "first", [], "any", false, false, false, 19)) {
                // line 20
                yield "                                      <li class=\"text-[14px] font-normal px-[5px]\">
                                          <i class=\"ri-arrow-right-double-fill text-[14px] font-semibold leading-[28px]\"></i>
                                      </li>
                                  ";
            }
            // line 24
            yield "                                  <li class=\"bb-breadcrumb-item px-[5px]\">
                                      ";
            // line 25
            if (CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "last", [], "any", false, false, false, 25)) {
                // line 26
                yield "                                          <span class=\"font-Poppins text-[#686e7d] text-[14px] leading-[28px] font-normal tracking-[0.03rem]\">
                                              ";
                // line 27
                yield CoreExtension::getAttribute($this->env, $this->source, $context["breadcrumb"], "text", [], "any", false, false, false, 27);
                yield "
                                          </span>
                                      ";
            } else {
                // line 30
                yield "                                          <a href=\"";
                yield CoreExtension::getAttribute($this->env, $this->source, $context["breadcrumb"], "href", [], "any", false, false, false, 30);
                yield "\"
                                            class=\"font-Poppins text-[14px] leading-[28px] tracking-[0.03rem] font-semibold text-[#686e7d] hover:text-[#6c7fd8] transition-all duration-300\">
                                              ";
                // line 32
                yield CoreExtension::getAttribute($this->env, $this->source, $context["breadcrumb"], "text", [], "any", false, false, false, 32);
                yield "
                                          </a>
                                      ";
            }
            // line 35
            yield "                                  </li>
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
        unset($context['_seq'], $context['_key'], $context['breadcrumb'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 37
        yield "                          </ul>
                      </div>
                  </div>
              </div>
          </div>
      </div>
  </section>  

<div id=\"common-information\" class=\"max-w-[1320px] mx-auto px-4\">
    ";
        // line 46
        $context["content_class"] = "col-span-12";
        // line 47
        yield "
    ";
        // line 48
        if ((($context["column_left"] ?? null) && ($context["column_right"] ?? null))) {
            // line 49
            yield "        ";
            $context["content_class"] = "col-span-12 lg:col-span-6";
            // line 50
            yield "    ";
        } elseif ((($context["column_left"] ?? null) || ($context["column_right"] ?? null))) {
            // line 51
            yield "        ";
            $context["content_class"] = "col-span-12 lg:col-span-9";
            // line 52
            yield "    ";
        }
        // line 53
        yield "
    <div class=\"grid grid-cols-12 gap-6\">

        ";
        // line 56
        yield ($context["column_left"] ?? null);
        yield "

        <div id=\"content\" class=\"";
        // line 58
        yield ($context["content_class"] ?? null);
        yield "\">
            ";
        // line 59
        yield ($context["content_top"] ?? null);
        yield "

            <h1 class=\"text-3xl font-bold mb-4\">
                ";
        // line 63
        yield "            </h1>

            ";
        // line 65
        yield ($context["description"] ?? null);
        yield "

            ";
        // line 67
        yield ($context["content_bottom"] ?? null);
        yield "
        </div>

        ";
        // line 70
        yield ($context["column_right"] ?? null);
        yield "

    </div>
</div>
";
        // line 74
        yield ($context["footer"] ?? null);
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "extension/blueberry/catalog/view/template/information/information.twig";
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
        return array (  207 => 74,  200 => 70,  194 => 67,  189 => 65,  185 => 63,  179 => 59,  175 => 58,  170 => 56,  165 => 53,  162 => 52,  159 => 51,  156 => 50,  153 => 49,  151 => 48,  148 => 47,  146 => 46,  135 => 37,  120 => 35,  114 => 32,  108 => 30,  102 => 27,  99 => 26,  97 => 25,  94 => 24,  88 => 20,  85 => 19,  68 => 18,  64 => 17,  55 => 11,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{{ header }}
  <!-- Breadcrumb -->
  <section class=\"section-breadcrumb mb-[20px] max-[1199px]:mb-[15px] border-b border-solid border-[#eee] bg-[#f8f8fb]\">
      <div class=\"flex flex-wrap justify-between relative items-center mx-auto min-[1400px]:max-w-[1320px] min-[1200px]:max-w-[1140px] min-[992px]:max-w-[960px] min-[768px]:max-w-[720px] min-[576px]:max-w-[540px]\">
          <div class=\"flex flex-wrap w-full\">
              <div class=\"w-full px-[12px]\">
                  <div class=\"flex flex-wrap w-full bb-breadcrumb-inner m-0 py-[20px] items-center\">
                      <!-- Page Title -->
                      <div class=\"min-[768px]:w-[50%] w-full px-[12px]\">
                          <h2 class=\"bb-breadcrumb-title font-quicksand tracking-[0.03rem] leading-[1.2] text-[16px] font-bold text-[#3d4750] max-[767px]:text-center max-[767px]:mb-[10px]\">
                              {{ heading_title }}
                          </h2>
                      </div>
                      <!-- Breadcrumb List -->
                      <div class=\"min-[768px]:w-[50%] w-full px-[12px]\">
                          <ul class=\"bb-breadcrumb-list mx-[-5px] flex justify-end max-[767px]:justify-center flex-wrap\">
                              <li class=\"bb-breadcrumb-item text-[14px] font-normal px-[5px]\"><a href=\"{{ base }}\" class=\"font-Poppins text-[14px] leading-[28px] tracking-[0.03rem] font-semibold text-[#686e7d]\"> <i class=\"ri-home-2-line\"></i> </a></li>
                              {% for breadcrumb in breadcrumbs %}
                                  {% if not loop.first %}
                                      <li class=\"text-[14px] font-normal px-[5px]\">
                                          <i class=\"ri-arrow-right-double-fill text-[14px] font-semibold leading-[28px]\"></i>
                                      </li>
                                  {% endif %}
                                  <li class=\"bb-breadcrumb-item px-[5px]\">
                                      {% if loop.last %}
                                          <span class=\"font-Poppins text-[#686e7d] text-[14px] leading-[28px] font-normal tracking-[0.03rem]\">
                                              {{ breadcrumb.text }}
                                          </span>
                                      {% else %}
                                          <a href=\"{{ breadcrumb.href }}\"
                                            class=\"font-Poppins text-[14px] leading-[28px] tracking-[0.03rem] font-semibold text-[#686e7d] hover:text-[#6c7fd8] transition-all duration-300\">
                                              {{ breadcrumb.text }}
                                          </a>
                                      {% endif %}
                                  </li>
                              {% endfor %}
                          </ul>
                      </div>
                  </div>
              </div>
          </div>
      </div>
  </section>  

<div id=\"common-information\" class=\"max-w-[1320px] mx-auto px-4\">
    {% set content_class = 'col-span-12' %}

    {% if column_left and column_right %}
        {% set content_class = 'col-span-12 lg:col-span-6' %}
    {% elseif column_left or column_right %}
        {% set content_class = 'col-span-12 lg:col-span-9' %}
    {% endif %}

    <div class=\"grid grid-cols-12 gap-6\">

        {{ column_left }}

        <div id=\"content\" class=\"{{ content_class }}\">
            {{ content_top }}

            <h1 class=\"text-3xl font-bold mb-4\">
                {# {{ heading_title }} #}
            </h1>

            {{ description }}

            {{ content_bottom }}
        </div>

        {{ column_right }}

    </div>
</div>
{{ footer }}", "extension/blueberry/catalog/view/template/information/information.twig", "D:\\XAMPP\\htdocs\\final-demo\\extension\\blueberry\\catalog\\view\\template\\information\\information.twig");
    }
}
