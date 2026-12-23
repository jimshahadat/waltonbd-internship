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

/* extension/blueberry/catalog/view/template/product/category_items.twig */
class __TwigTemplate_7c3b219674b9258c8ff0e2df11fb0b0b extends Template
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
        if (($context["products"] ?? null)) {
            // line 2
            yield "
\t<div class=\"w-full\">
\t\t<div class=\"bb-shop-pro-inner p-2 xl:p-0\">
\t\t\t<div class=\"flex flex-wrap\">
\t\t\t\t<div class=\"w-full\">
\t\t\t\t\t<div class=\"bb-pro-list-top mb-[24px] rounded-[20px] bg-[#f8f8fb] border-[1px] border-solid border-[#eee] justify-between\">
\t\t\t\t\t\t<div class=\"flex lg:flex-wrap justify-between w-full\">
\t\t\t\t\t\t\t<div class=\"w-[50%] md:w-[20%] px-[12px] max-[420px]:w-full hidden md:flex\">
\t\t\t\t\t\t\t\t<div class=\"bb-bl-btn py-[10px] flex max-[420px]:justify-center\">
\t\t\t\t\t\t\t\t\t<button type=\"button\" id=\"button-grid\" class=\"grid-btn btn-grid-100 h-[38px] w-[38px] flex justify-center items-center border-[0] p-[5px] bg-transparent mr-[5px] active\" title=\"grid\">
\t\t\t\t\t\t\t\t\t\t<i class=\"ri-apps-line text-[20px]\"></i>
\t\t\t\t\t\t\t\t\t</button>
\t\t\t\t\t\t\t\t\t<button type=\"button\" id=\"button-list\" class=\"grid-btn btn-list-100 h-[38px] w-[38px] flex justify-center items-center border-[0] p-[5px] bg-transparent\" title=\"grid\">
\t\t\t\t\t\t\t\t\t\t<i class=\"ri-list-unordered text-[20px]\"></i>
\t\t\t\t\t\t\t\t\t</button>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t<div class=\"w-[50%] md:w-[35%] px-[12px] max-[420px]:w-full flex lg:hidden\">
                                <a href=\"javascript:void(0)\" class=\"bb-toggle-filter py-1\">
                                    <div class=\"bg-[#6c7fd8] border border-[#fff] rounded-xl px-4  py-2 text-[14px] text-[#fff]\"> <i class=\"ri-filter-3-fill mt-1 text-[#fff]\"></i> Filter</div>
                                </a>
                            </div>

                            <div class=\"w-[50%] md:w-[35%] px-[12px] max-[420px]:w-full\">
\t\t\t\t\t\t\t\t<div class=\"bb-select-inner h-full py-[10px] flex items-center justify-end max-[420px]:justify-center\">
\t\t\t\t\t\t\t\t\t<div class=\"custom-select w-[130px] mr-[40px] flex justify-end text-[#777]  items-center text-[14px] relative max-[420px]:w-[100px] max-[420px]:justify-left\"> 
\t\t\t\t\t\t\t\t\t\t<span class=\"text-[14px] font-medium text-[#777] tracking-[0.2px] whitespace-nowrap mr-[8px] text-end\">
\t\t\t\t\t\t\t\t\t\t\tSort:
\t\t\t\t\t\t\t\t\t\t</span> 
\t\t\t\t\t\t\t\t\t\t<select id=\"input-short\">
\t\t\t\t\t\t\t\t\t\t\t\t";
            // line 33
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable($context["sorts"]);
            foreach ($context['_seq'] as $context["_key"] => $context["sorts"]) {
                // line 34
                yield "\t\t\t\t\t\t\t\t\t\t\t\t\t<option value=\"";
                yield CoreExtension::getAttribute($this->env, $this->source, $context["sorts"], "href", [], "any", false, false, false, 34);
                yield "\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t";
                // line 35
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["sorts"], "value", [], "any", false, false, false, 35) == Twig\Extension\CoreExtension::sprintf("%s-%s", ($context["sort"] ?? null), ($context["order"] ?? null)))) {
                    yield " selected";
                }
                yield ">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t";
                // line 36
                yield CoreExtension::getAttribute($this->env, $this->source, $context["sorts"], "text", [], "any", false, false, false, 36);
                yield "
\t\t\t\t\t\t\t\t\t\t\t\t\t</option>
\t\t\t\t\t\t\t\t\t\t\t\t";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['sorts'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 39
            yield "\t\t\t\t\t\t\t\t\t\t</select>
\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t</div>
                            </div>

\t\t\t\t\t\t\t";
            // line 59
            yield "
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t</div>

\t\t\t\t<div id=\"product-list\" class=\"grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3 xl:grid-cols-4 gap-2 lg:gap-6 items-stretch\">
\t\t\t\t\t";
            // line 65
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["products"] ?? null));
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
            foreach ($context['_seq'] as $context["_key"] => $context["product"]) {
                // line 66
                yield "\t\t\t\t\t\t<div class=\"h-full flex\" data-aos=\"fade-up\" data-aos-duration=\"1000\" data-aos-delay=\"";
                yield (CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, false, 66) * 100);
                yield "\">
\t\t\t\t\t\t\t";
                // line 67
                yield $context["product"];
                yield "
\t\t\t\t\t\t</div>
\t\t\t\t\t";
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
            unset($context['_seq'], $context['_key'], $context['product'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 70
            yield "
\t\t\t\t</div>

\t\t\t\t<div class=\"w-full px-[12px] mt-5\">
\t\t\t\t\t<div class=\"bb-pro-pagination mb-[24px] flex justify-between items-center max-[575px]:flex-col max-[575px]:items-center\">

\t\t\t\t\t\t";
            // line 77
            yield "\t\t\t\t\t\t<p class=\"font-Poppins text-[15px] text-[#686e7d] font-light leading-[28px] tracking-[0.03rem] max-[575px]:mb-[10px]\">
\t\t\t\t\t\t\t";
            // line 78
            yield ($context["results"] ?? null);
            yield "
\t\t\t\t\t\t</p>

\t\t\t\t\t\t";
            // line 82
            yield "\t\t\t\t\t\t<div class=\"bb-pagination\">
\t\t\t\t\t\t\t";
            // line 83
            yield ($context["pagination"] ?? null);
            yield "
\t\t\t\t\t\t</div>

\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</div>
\t\t</div>
\t</div>

";
        }
        // line 93
        yield "
";
        // line 94
        if (( !($context["categories"] ?? null) &&  !($context["products"] ?? null))) {
            // line 95
            yield "\t<div class=\"space-y-4\">
\t\t<p>";
            // line 96
            yield ($context["text_no_results"] ?? null);
            yield "</p>

\t\t<div class=\"text-right\">
\t\t\t<a href=\"";
            // line 99
            yield ($context["continue"] ?? null);
            yield "\"
\t\t\t   class=\"inline-block bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md transition\">
\t\t\t\t";
            // line 101
            yield ($context["button_continue"] ?? null);
            yield "
\t\t\t</a>
\t\t</div>
\t</div>
";
        }
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "extension/blueberry/catalog/view/template/product/category_items.twig";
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
        return array (  207 => 101,  202 => 99,  196 => 96,  193 => 95,  191 => 94,  188 => 93,  175 => 83,  172 => 82,  166 => 78,  163 => 77,  155 => 70,  138 => 67,  133 => 66,  116 => 65,  108 => 59,  101 => 39,  92 => 36,  86 => 35,  81 => 34,  77 => 33,  44 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% if products %}

\t<div class=\"w-full\">
\t\t<div class=\"bb-shop-pro-inner p-2 xl:p-0\">
\t\t\t<div class=\"flex flex-wrap\">
\t\t\t\t<div class=\"w-full\">
\t\t\t\t\t<div class=\"bb-pro-list-top mb-[24px] rounded-[20px] bg-[#f8f8fb] border-[1px] border-solid border-[#eee] justify-between\">
\t\t\t\t\t\t<div class=\"flex lg:flex-wrap justify-between w-full\">
\t\t\t\t\t\t\t<div class=\"w-[50%] md:w-[20%] px-[12px] max-[420px]:w-full hidden md:flex\">
\t\t\t\t\t\t\t\t<div class=\"bb-bl-btn py-[10px] flex max-[420px]:justify-center\">
\t\t\t\t\t\t\t\t\t<button type=\"button\" id=\"button-grid\" class=\"grid-btn btn-grid-100 h-[38px] w-[38px] flex justify-center items-center border-[0] p-[5px] bg-transparent mr-[5px] active\" title=\"grid\">
\t\t\t\t\t\t\t\t\t\t<i class=\"ri-apps-line text-[20px]\"></i>
\t\t\t\t\t\t\t\t\t</button>
\t\t\t\t\t\t\t\t\t<button type=\"button\" id=\"button-list\" class=\"grid-btn btn-list-100 h-[38px] w-[38px] flex justify-center items-center border-[0] p-[5px] bg-transparent\" title=\"grid\">
\t\t\t\t\t\t\t\t\t\t<i class=\"ri-list-unordered text-[20px]\"></i>
\t\t\t\t\t\t\t\t\t</button>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t<div class=\"w-[50%] md:w-[35%] px-[12px] max-[420px]:w-full flex lg:hidden\">
                                <a href=\"javascript:void(0)\" class=\"bb-toggle-filter py-1\">
                                    <div class=\"bg-[#6c7fd8] border border-[#fff] rounded-xl px-4  py-2 text-[14px] text-[#fff]\"> <i class=\"ri-filter-3-fill mt-1 text-[#fff]\"></i> Filter</div>
                                </a>
                            </div>

                            <div class=\"w-[50%] md:w-[35%] px-[12px] max-[420px]:w-full\">
\t\t\t\t\t\t\t\t<div class=\"bb-select-inner h-full py-[10px] flex items-center justify-end max-[420px]:justify-center\">
\t\t\t\t\t\t\t\t\t<div class=\"custom-select w-[130px] mr-[40px] flex justify-end text-[#777]  items-center text-[14px] relative max-[420px]:w-[100px] max-[420px]:justify-left\"> 
\t\t\t\t\t\t\t\t\t\t<span class=\"text-[14px] font-medium text-[#777] tracking-[0.2px] whitespace-nowrap mr-[8px] text-end\">
\t\t\t\t\t\t\t\t\t\t\tSort:
\t\t\t\t\t\t\t\t\t\t</span> 
\t\t\t\t\t\t\t\t\t\t<select id=\"input-short\">
\t\t\t\t\t\t\t\t\t\t\t\t{% for sorts in sorts %}
\t\t\t\t\t\t\t\t\t\t\t\t\t<option value=\"{{ sorts.href }}\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% if sorts.value == '%s-%s'|format(sort, order) %} selected{% endif %}>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t{{ sorts.text }}
\t\t\t\t\t\t\t\t\t\t\t\t\t</option>
\t\t\t\t\t\t\t\t\t\t\t\t{% endfor %}
\t\t\t\t\t\t\t\t\t\t</select>
\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t</div>
                            </div>

\t\t\t\t\t\t\t{# <div class=\"w-[50%] md:w-[15%] px-[12px] max-[420px]:w-full\">
                                <div class=\"bb-select-inner h-full py-[10px] flex items-center justify-end max-[420px]:justify-center\">
                                    <div class=\"relative w-[130px] max-[420px]:w-[100px]\">
                                        <select id=\"input-limit\"
                                            class=\"w-full appearance-none bg-white border border-[#e5e7eb] rounded-xl px-4 py-2.5 pr-10 text-[14px] font-medium text-[#3d4750] shadow-sm cursor-pointer transition-all duration-300 hover:border-[#6c7fd8] focus:border-[#6c7fd8] focus:ring-2 focus:ring-[#6c7fd8]/20 focus:outline-none\">
                                            {% for limits in limits %}
                                                <option value=\"{{ limits.href }}\"{% if limits.value == limit %} selected{% endif %}>
                                                    {{ limits.text }}
                                                </option>
                                            {% endfor %}
                                        </select>
                                        <i class=\"ri-arrow-down-s-line absolute right-3 top-1/2 -translate-y-1/2 text-[#6c7fd8] text-[18px] pointer-events-none\"></i>
                                    </div>
                                </div>
                            </div> #}

\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t</div>

\t\t\t\t<div id=\"product-list\" class=\"grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3 xl:grid-cols-4 gap-2 lg:gap-6 items-stretch\">
\t\t\t\t\t{% for product in products %}
\t\t\t\t\t\t<div class=\"h-full flex\" data-aos=\"fade-up\" data-aos-duration=\"1000\" data-aos-delay=\"{{ loop.index * 100 }}\">
\t\t\t\t\t\t\t{{ product }}
\t\t\t\t\t\t</div>
\t\t\t\t\t{% endfor %}

\t\t\t\t</div>

\t\t\t\t<div class=\"w-full px-[12px] mt-5\">
\t\t\t\t\t<div class=\"bb-pro-pagination mb-[24px] flex justify-between items-center max-[575px]:flex-col max-[575px]:items-center\">

\t\t\t\t\t\t{# Results Text #}
\t\t\t\t\t\t<p class=\"font-Poppins text-[15px] text-[#686e7d] font-light leading-[28px] tracking-[0.03rem] max-[575px]:mb-[10px]\">
\t\t\t\t\t\t\t{{ results }}
\t\t\t\t\t\t</p>

\t\t\t\t\t\t{# Pagination Links #}
\t\t\t\t\t\t<div class=\"bb-pagination\">
\t\t\t\t\t\t\t{{ pagination }}
\t\t\t\t\t\t</div>

\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</div>
\t\t</div>
\t</div>

{% endif %}

{% if not categories and not products %}
\t<div class=\"space-y-4\">
\t\t<p>{{ text_no_results }}</p>

\t\t<div class=\"text-right\">
\t\t\t<a href=\"{{ continue }}\"
\t\t\t   class=\"inline-block bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md transition\">
\t\t\t\t{{ button_continue }}
\t\t\t</a>
\t\t</div>
\t</div>
{% endif %}", "extension/blueberry/catalog/view/template/product/category_items.twig", "D:\\XAMPP\\htdocs\\final-demo\\extension\\blueberry\\catalog\\view\\template\\product\\category_items.twig");
    }
}
