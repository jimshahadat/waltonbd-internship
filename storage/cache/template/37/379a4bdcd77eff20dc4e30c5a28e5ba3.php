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

/* extension/blueberry/catalog/view/template/product/category.twig */
class __TwigTemplate_222d4d9cad27d07fdc487c26d2ffa3ac extends Template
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
<div id=\"alert\"></div>
<div id=\"product-category\" class=\"max-w-[1320px] mx-auto\">
\t";
        // line 4
        $context["content_class"] = "col-span-12";
        // line 5
        yield "\t";
        if ((($context["column_left"] ?? null) && ($context["column_right"] ?? null))) {
            // line 6
            yield "\t\t";
            $context["content_class"] = "col-span-12 lg:col-span-6";
            // line 7
            yield "\t";
        } elseif ((($context["column_left"] ?? null) || ($context["column_right"] ?? null))) {
            // line 8
            yield "\t\t";
            $context["content_class"] = "col-span-12 lg:col-span-9";
            // line 9
            yield "\t";
        }
        // line 10
        yield "\t<!-- Breadcrumb -->
\t<section class=\"section-breadcrumb mb-[5px] lg:mb-[20px] border-b border-solid border-[#eee] bg-[#f8f8fb]\">
\t\t<div class=\"flex flex-wrap justify-between relative items-center mx-auto min-[1400px]:max-w-[1320px] min-[1200px]:max-w-[1140px] min-[992px]:max-w-[960px] min-[768px]:max-w-[720px] min-[576px]:max-w-[540px]\">
\t\t\t<div class=\"flex flex-wrap w-full\">
\t\t\t\t<div class=\"w-full px-[12px]\">
\t\t\t\t\t<div class=\"flex flex-wrap w-full bb-breadcrumb-inner m-0 py-[10px] items-center\">
\t\t\t\t\t\t<!-- Breadcrumb List -->
\t\t\t\t\t\t<div class=\"w-full px-[12px]\">
\t\t\t\t\t\t\t<ul class=\"bb-breadcrumb-list mx-[-5px] flex justify-start max-[767px]:justify-center flex-wrap\">
\t\t\t\t\t\t\t\t<li class=\"bb-breadcrumb-item text-[14px] font-normal px-[5px]\"><a href=\"";
        // line 19
        yield ($context["base"] ?? null);
        yield "\" class=\"font-Poppins text-[14px] leading-[28px] tracking-[0.03rem] font-semibold text-[#686e7d]\"> Home</a></li>
\t\t\t\t\t\t\t\t";
        // line 20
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
            // line 21
            yield "\t\t\t\t\t\t\t\t\t";
            if ( !CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "first", [], "any", false, false, false, 21)) {
                // line 22
                yield "\t\t\t\t\t\t\t\t\t\t<li class=\"text-[14px] font-normal px-[5px]\">
\t\t\t\t\t\t\t\t\t\t\t<i class=\"ri-arrow-right-double-fill text-[14px] font-semibold leading-[28px]\"></i>
\t\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t";
            }
            // line 26
            yield "\t\t\t\t\t\t\t\t\t<li class=\"bb-breadcrumb-item px-[5px]\">
\t\t\t\t\t\t\t\t\t\t";
            // line 27
            if (CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "last", [], "any", false, false, false, 27)) {
                // line 28
                yield "\t\t\t\t\t\t\t\t\t\t\t<span class=\"font-Poppins text-[#686e7d] text-[14px] leading-[28px] font-normal tracking-[0.03rem]\">
                                              ";
                // line 29
                yield CoreExtension::getAttribute($this->env, $this->source, $context["breadcrumb"], "text", [], "any", false, false, false, 29);
                yield "
                                          </span>
\t\t\t\t\t\t\t\t\t\t";
            } else {
                // line 32
                yield "\t\t\t\t\t\t\t\t\t\t\t<a href=\"";
                yield CoreExtension::getAttribute($this->env, $this->source, $context["breadcrumb"], "href", [], "any", false, false, false, 32);
                yield "\"
\t\t\t\t\t\t\t\t\t\t\t   class=\"font-Poppins text-[14px] leading-[28px] tracking-[0.03rem] font-semibold text-[#686e7d] hover:text-[#6c7fd8] transition-all duration-300\">
\t\t\t\t\t\t\t\t\t\t\t\t";
                // line 34
                yield CoreExtension::getAttribute($this->env, $this->source, $context["breadcrumb"], "text", [], "any", false, false, false, 34);
                yield "
\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t";
            }
            // line 37
            yield "\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t";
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
        // line 39
        yield "\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</div>
\t\t</div>
\t</section>
\t";
        // line 46
        yield ($context["content_top"] ?? null);
        yield "


\t<!-- Category section -->
\t<section class=\"section-category pt-[10px] max-[1199px]:pt-[15px] mb-[15px]\">
\t\t<div class=\"flex flex-wrap justify-between relative items-center mx-auto min-[1400px]:max-w-[1320px] min-[1200px]:max-w-[1140px] min-[992px]:max-w-[960px] min-[768px]:max-w-[720px] min-[576px]:max-w-[540px]\">
\t\t\t<div class=\"flex flex-wrap w-full\">
\t\t\t\t<div class=\"w-full px-[12px]\">
\t\t\t\t\t<div class=\"bb-category-5-colum owl-carousel\">
\t\t\t\t\t\t";
        // line 56
        yield "\t\t\t\t\t\t";
        $context["bg_classes"] = ["bg-[#fef1f1]", "bg-[#e1fcf2]", "bg-[#f4f1fe]", "bg-[#e1fcf2]", "bg-[#fbf9e4]"];
        // line 63
        yield "\t\t\t\t\t\t";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["categories"] ?? null));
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
        foreach ($context['_seq'] as $context["_key"] => $context["category"]) {
            // line 64
            yield "\t\t\t\t\t\t\t";
            $context["bg_class"] = (($_v0 = ($context["bg_classes"] ?? null)) && is_array($_v0) || $_v0 instanceof ArrayAccess ? ($_v0[(CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index0", [], "any", false, false, false, 64) % Twig\Extension\CoreExtension::length($this->env->getCharset(), ($context["bg_classes"] ?? null)))] ?? null) : null);
            // line 65
            yield "\t\t\t\t\t\t\t";
            $context["delay"] = (CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, false, 65) * 200);
            // line 66
            yield "\t\t\t\t\t\t\t<div class=\"bb-category-box p-[15px] rounded-[20px] flex flex-col items-center text-center max-[1399px]:p-[20px] ";
            yield ($context["bg_class"] ?? null);
            yield "\"
\t\t\t\t\t\t\t     data-aos=\"flip-left\"
\t\t\t\t\t\t\t     data-aos-duration=\"1000\"
\t\t\t\t\t\t\t     data-aos-delay=\"";
            // line 69
            yield ($context["delay"] ?? null);
            yield "\">
\t\t\t\t\t\t\t\t<!-- Category Image -->
\t\t\t\t\t\t\t\t<div class=\"category-image mb-[12px]\">
\t\t\t\t\t\t\t\t\t";
            // line 72
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["category"], "thumb", [], "any", true, true, false, 72) && CoreExtension::getAttribute($this->env, $this->source, $context["category"], "thumb", [], "any", false, false, false, 72))) {
                // line 73
                yield "\t\t\t\t\t\t\t\t\t\t<img src=\"";
                yield CoreExtension::getAttribute($this->env, $this->source, $context["category"], "thumb", [], "any", false, false, false, 73);
                yield "\"
\t\t\t\t\t\t\t\t\t\t     alt=\"";
                // line 74
                yield CoreExtension::getAttribute($this->env, $this->source, $context["category"], "name", [], "any", false, false, false, 74);
                yield "\"
\t\t\t\t\t\t\t\t\t\t     class=\"w-[150px] h-[150px] object-contain
                                                max-[1399px]:h-[65px] max-[1399px]:w-[65px]
                                                max-[1199px]:h-[50px] max-[1199px]:w-[50px]\">
\t\t\t\t\t\t\t\t\t";
            } else {
                // line 79
                yield "\t\t\t\t\t\t\t\t\t\t<img src=\"extension/blueberry/catalog/view/img/no_image.png\"
\t\t\t\t\t\t\t\t\t\t     alt=\"";
                // line 80
                yield CoreExtension::getAttribute($this->env, $this->source, $context["category"], "name", [], "any", false, false, false, 80);
                yield "\"
\t\t\t\t\t\t\t\t\t\t     class=\"w-[150px] h-[150px] object-contain
                                                max-[1399px]:h-[65px] max-[1399px]:w-[65px]
                                                max-[1199px]:h-[50px] max-[1199px]:w-[50px]\">
\t\t\t\t\t\t\t\t\t";
            }
            // line 85
            yield "\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t<!-- Category Content -->
\t\t\t\t\t\t\t\t<div class=\"category-sub-contact\">
\t\t\t\t\t\t\t\t\t<h5 class=\"mb-[2px] text-[16px] font-quicksand text-[#3d4750] font-semibold tracking-[0.03rem] leading-[1.2] h-[35px]\">
\t\t\t\t\t\t\t\t\t\t<a href=\"";
            // line 89
            yield CoreExtension::getAttribute($this->env, $this->source, $context["category"], "href", [], "any", false, false, false, 89);
            yield "\"
\t\t\t\t\t\t\t\t\t\t   class=\"font-Poppins text-[16px] font-medium leading-[1.2] tracking-[0.03rem] text-[#3d4750] capitalize hover:text-[#6c7fd8] transition-all duration-300\">
\t\t\t\t\t\t\t\t\t\t\t";
            // line 91
            yield CoreExtension::getAttribute($this->env, $this->source, $context["category"], "name", [], "any", false, false, false, 91);
            yield "
\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t</h5>
\t\t\t\t\t\t\t\t\t";
            // line 94
            if (CoreExtension::getAttribute($this->env, $this->source, $context["category"], "product_count", [], "any", true, true, false, 94)) {
                // line 95
                yield "\t\t\t\t\t\t\t\t\t\t<p class=\"font-Poppins text-[13px] text-[#686e7d] leading-[25px] font-light tracking-[0.03rem]\">
\t\t\t\t\t\t\t\t\t\t\t";
                // line 96
                yield CoreExtension::getAttribute($this->env, $this->source, $context["category"], "product_count", [], "any", false, false, false, 96);
                yield " items
\t\t\t\t\t\t\t\t\t\t</p>
\t\t\t\t\t\t\t\t\t";
            }
            // line 99
            yield "\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t";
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
        unset($context['_seq'], $context['_key'], $context['category'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 103
        yield "
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</div>
\t\t</div>
\t</section>

\t<div class=\"grid grid-cols-12 gap-6\">

\t\t";
        // line 112
        if (($context["column_left"] ?? null)) {
            // line 113
            yield "\t\t\t<aside id=\"mobile_filter_content_top\" class=\"col-span-12 lg:col-span-3 hidden lg:block sticky top-20 self-start\">
\t\t\t\t<div class=\"w-full\">
                    <div id=\"compare-widget\" class=\"bb-pro-list-top mb-[24px] rounded-[20px] flex bg-[#f8f8fb] border-[1px] border-solid border-[#eee] justify-between";
            // line 115
            if ((($context["compare_count"] ?? null) <= 0)) {
                yield " hidden";
            }
            yield "\">
                        <div class=\"flex lg:flex-wrap justify-between w-full\">
                              <a href=\"";
            // line 117
            yield ($context["compare"] ?? null);
            yield "\"
                                  id=\"compare-total\"
                                  class=\"inline-flex items-center gap-2 px-4 py-4 text-dark rounded-md transition duration-200\">
                                      <i class=\"ri-arrow-left-right-line text-lg\"></i>
                                      <span class=\"hidden xl:inline\" id=\"compare-total-text\">
                                          ";
            // line 122
            yield ($context["text_compare"] ?? null);
            yield "
                                      </span>
                              </a>
                        </div>
                    </div>
                </div>
\t\t\t\t<div id=\"column_left_content\" class=\"bb-shop-wrap bg-[#f8f8fb] border border-solid border-[#eee] rounded-[20px] p-[20px]\">
\t\t\t\t";
            // line 129
            if ((array_key_exists("price_range", $context) && (CoreExtension::getAttribute($this->env, $this->source, ($context["price_range"] ?? null), "max", [], "any", false, false, false, 129) > 0))) {
                // line 130
                yield "\t\t\t\t\t\t<div class=\"rounded-xl border border-gray-200 bg-white p-4 mb-5\">
\t\t\t\t\t\t\t<div class=\"mb-2 flex items-center justify-between\">
\t\t\t\t\t\t\t\t<h3 class=\"font-quicksand text-base font-bold text-[#3d4750]\">Price Range</h3>
\t\t\t\t\t\t\t\t<span class=\"rounded-full bg-[#6c7fd8]/10 px-2 py-0.5 text-[10px] font-semibold text-[#6c7fd8]\">Filter</span>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t<div class=\"mb-2\">
\t\t\t\t\t\t\t\t<div id=\"slider-range\"
\t\t\t\t\t\t\t\t     data-min=\"";
                // line 137
                yield ((CoreExtension::getAttribute($this->env, $this->source, ($context["price_range"] ?? null), "min", [], "any", true, true, false, 137)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["price_range"] ?? null), "min", [], "any", false, false, false, 137), 0)) : (0));
                yield "\"
\t\t\t\t\t\t\t\t     data-max=\"";
                // line 138
                yield ((CoreExtension::getAttribute($this->env, $this->source, ($context["price_range"] ?? null), "max", [], "any", true, true, false, 138)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["price_range"] ?? null), "max", [], "any", false, false, false, 138), 0)) : (0));
                yield "\"
\t\t\t\t\t\t\t\t     data-value-min=\"";
                // line 139
                yield ((array_key_exists("price_min", $context)) ? (Twig\Extension\CoreExtension::default(($context["price_min"] ?? null), "")) : (""));
                yield "\"
\t\t\t\t\t\t\t\t     data-value-max=\"";
                // line 140
                yield ((array_key_exists("price_max", $context)) ? (Twig\Extension\CoreExtension::default(($context["price_max"] ?? null), "")) : (""));
                yield "\"></div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t<div class=\"mb-2\">
\t\t\t\t\t\t\t\t<input id=\"amount\" type=\"text\" readonly class=\"h-8 w-full rounded-lg border border-gray-200 bg-gray-50 px-3 text-center text-sm font-semibold text-gray-700 outline-none\">
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t<div class=\"flex gap-2\">
\t\t\t\t\t\t\t\t<button id=\"apply-price\" type=\"button\" class=\"flex-1 rounded-lg bg-[#6c7fd8] px-3 py-1 text-sm font-medium text-white transition hover:bg-[#5b6ecc]\">Apply</button>
\t\t\t\t\t\t\t\t<button id=\"reset-price\" type=\"button\" class=\"rounded-lg border border-[#6c7fd8] px-4 py-1 text-sm font-medium text-[#6c7fd8] transition hover:bg-[#6c7fd8] hover:text-white\">Reset</button>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t";
            }
            // line 151
            yield "\t\t\t\t\t";
            yield ($context["column_left"] ?? null);
            yield "
\t\t\t\t</div>
\t\t\t</aside>
\t\t";
        }
        // line 155
        yield "
\t\t<div class=\"
            ";
        // line 157
        if ((($context["column_left"] ?? null) && ($context["column_right"] ?? null))) {
            // line 158
            yield "                col-span-12 lg:col-span-6
            ";
        } elseif ((        // line 159
($context["column_left"] ?? null) || ($context["column_right"] ?? null))) {
            // line 160
            yield "                col-span-12 lg:col-span-9
            ";
        } else {
            // line 162
            yield "                col-span-12
            ";
        }
        // line 164
        yield "        \">
\t\t\t<div id=\"category-products\">
\t\t\t\t";
        // line 166
        yield ($context["category_items"] ?? null);
        yield "
\t\t\t</div>

\t\t</div>

\t\t";
        // line 171
        if (($context["column_right"] ?? null)) {
            // line 172
            yield "\t\t\t<aside class=\"col-span-12 lg:col-span-3\">
\t\t\t\t";
            // line 173
            yield ($context["column_right"] ?? null);
            yield "
\t\t\t</aside>
\t\t";
        }
        // line 176
        yield "
\t</div>

\t";
        // line 179
        yield ($context["content_bottom"] ?? null);
        yield "

\t<div class=\"bb-mobile-filter-overlay hidden w-full h-screen fixed top-[0] left-[0] bg-[#000000cc] z-[16]\"></div>
\t<div id=\"bb-mobile-filter\" class=\"bb-mobile-filter transition-all duration-[0.3s] ease-in-out w-[340px] h-full pt-[15px] px-[20px] pb-[20px] fixed top-[0] right-[auto] left-[0] bg-[#fff] translate-x-[-100%] flex flex-col z-[17] overflow-auto max-[480px]:w-[300px]\">
\t\t<div class=\"bb-menu-title w-full pb-[10px] flex flex-wrap justify-between\">
\t\t\t<span class=\"menu_title font-Poppins flex items-center text-[16px] text-[#3d4750] font-semibold leading-[26px] tracking-[0.02rem]\">My Filter</span>
\t\t\t<button type=\"button\" class=\"bb-close-common-btn bb-close-filter transition-all duration-[0.3s] ease-in-out w-[25px] h-[25px] absolute top-[15px] right-[-0px] bg-[#e04e4eb3] rounded-[10px] cursor-pointer hover:bg-[#e04e4e]\" title=\"Close\"></button>
\t\t</div>
\t\t<div id=\"column_left_content_show\" class=\"bb-filter-inner\">
\t\t</div>
\t</div>

</div>
";
        // line 192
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
        return "extension/blueberry/catalog/view/template/product/category.twig";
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
        return array (  429 => 192,  413 => 179,  408 => 176,  402 => 173,  399 => 172,  397 => 171,  389 => 166,  385 => 164,  381 => 162,  377 => 160,  375 => 159,  372 => 158,  370 => 157,  366 => 155,  358 => 151,  344 => 140,  340 => 139,  336 => 138,  332 => 137,  323 => 130,  321 => 129,  311 => 122,  303 => 117,  296 => 115,  292 => 113,  290 => 112,  279 => 103,  262 => 99,  256 => 96,  253 => 95,  251 => 94,  245 => 91,  240 => 89,  234 => 85,  226 => 80,  223 => 79,  215 => 74,  210 => 73,  208 => 72,  202 => 69,  195 => 66,  192 => 65,  189 => 64,  171 => 63,  168 => 56,  156 => 46,  147 => 39,  132 => 37,  126 => 34,  120 => 32,  114 => 29,  111 => 28,  109 => 27,  106 => 26,  100 => 22,  97 => 21,  80 => 20,  76 => 19,  65 => 10,  62 => 9,  59 => 8,  56 => 7,  53 => 6,  50 => 5,  48 => 4,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{{ header }}
<div id=\"alert\"></div>
<div id=\"product-category\" class=\"max-w-[1320px] mx-auto\">
\t{% set content_class = 'col-span-12' %}
\t{% if column_left and column_right %}
\t\t{% set content_class = 'col-span-12 lg:col-span-6' %}
\t{% elseif column_left or column_right %}
\t\t{% set content_class = 'col-span-12 lg:col-span-9' %}
\t{% endif %}
\t<!-- Breadcrumb -->
\t<section class=\"section-breadcrumb mb-[5px] lg:mb-[20px] border-b border-solid border-[#eee] bg-[#f8f8fb]\">
\t\t<div class=\"flex flex-wrap justify-between relative items-center mx-auto min-[1400px]:max-w-[1320px] min-[1200px]:max-w-[1140px] min-[992px]:max-w-[960px] min-[768px]:max-w-[720px] min-[576px]:max-w-[540px]\">
\t\t\t<div class=\"flex flex-wrap w-full\">
\t\t\t\t<div class=\"w-full px-[12px]\">
\t\t\t\t\t<div class=\"flex flex-wrap w-full bb-breadcrumb-inner m-0 py-[10px] items-center\">
\t\t\t\t\t\t<!-- Breadcrumb List -->
\t\t\t\t\t\t<div class=\"w-full px-[12px]\">
\t\t\t\t\t\t\t<ul class=\"bb-breadcrumb-list mx-[-5px] flex justify-start max-[767px]:justify-center flex-wrap\">
\t\t\t\t\t\t\t\t<li class=\"bb-breadcrumb-item text-[14px] font-normal px-[5px]\"><a href=\"{{ base }}\" class=\"font-Poppins text-[14px] leading-[28px] tracking-[0.03rem] font-semibold text-[#686e7d]\"> Home</a></li>
\t\t\t\t\t\t\t\t{% for breadcrumb in breadcrumbs %}
\t\t\t\t\t\t\t\t\t{% if not loop.first %}
\t\t\t\t\t\t\t\t\t\t<li class=\"text-[14px] font-normal px-[5px]\">
\t\t\t\t\t\t\t\t\t\t\t<i class=\"ri-arrow-right-double-fill text-[14px] font-semibold leading-[28px]\"></i>
\t\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t{% endif %}
\t\t\t\t\t\t\t\t\t<li class=\"bb-breadcrumb-item px-[5px]\">
\t\t\t\t\t\t\t\t\t\t{% if loop.last %}
\t\t\t\t\t\t\t\t\t\t\t<span class=\"font-Poppins text-[#686e7d] text-[14px] leading-[28px] font-normal tracking-[0.03rem]\">
                                              {{ breadcrumb.text }}
                                          </span>
\t\t\t\t\t\t\t\t\t\t{% else %}
\t\t\t\t\t\t\t\t\t\t\t<a href=\"{{ breadcrumb.href }}\"
\t\t\t\t\t\t\t\t\t\t\t   class=\"font-Poppins text-[14px] leading-[28px] tracking-[0.03rem] font-semibold text-[#686e7d] hover:text-[#6c7fd8] transition-all duration-300\">
\t\t\t\t\t\t\t\t\t\t\t\t{{ breadcrumb.text }}
\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t{% endif %}
\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t{% endfor %}
\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</div>
\t\t</div>
\t</section>
\t{{ content_top }}


\t<!-- Category section -->
\t<section class=\"section-category pt-[10px] max-[1199px]:pt-[15px] mb-[15px]\">
\t\t<div class=\"flex flex-wrap justify-between relative items-center mx-auto min-[1400px]:max-w-[1320px] min-[1200px]:max-w-[1140px] min-[992px]:max-w-[960px] min-[768px]:max-w-[720px] min-[576px]:max-w-[540px]\">
\t\t\t<div class=\"flex flex-wrap w-full\">
\t\t\t\t<div class=\"w-full px-[12px]\">
\t\t\t\t\t<div class=\"bb-category-5-colum owl-carousel\">
\t\t\t\t\t\t{# Background color classes to rotate #}
\t\t\t\t\t\t{% set bg_classes = [
\t\t\t\t\t\t\t'bg-[#fef1f1]',
\t\t\t\t\t\t\t'bg-[#e1fcf2]',
\t\t\t\t\t\t\t'bg-[#f4f1fe]',
\t\t\t\t\t\t\t'bg-[#e1fcf2]',
\t\t\t\t\t\t\t'bg-[#fbf9e4]'
\t\t\t\t\t\t] %}
\t\t\t\t\t\t{% for category in categories %}
\t\t\t\t\t\t\t{% set bg_class = bg_classes[loop.index0 % bg_classes|length] %}
\t\t\t\t\t\t\t{% set delay = loop.index * 200 %}
\t\t\t\t\t\t\t<div class=\"bb-category-box p-[15px] rounded-[20px] flex flex-col items-center text-center max-[1399px]:p-[20px] {{ bg_class }}\"
\t\t\t\t\t\t\t     data-aos=\"flip-left\"
\t\t\t\t\t\t\t     data-aos-duration=\"1000\"
\t\t\t\t\t\t\t     data-aos-delay=\"{{ delay }}\">
\t\t\t\t\t\t\t\t<!-- Category Image -->
\t\t\t\t\t\t\t\t<div class=\"category-image mb-[12px]\">
\t\t\t\t\t\t\t\t\t{% if category.thumb is defined and category.thumb %}
\t\t\t\t\t\t\t\t\t\t<img src=\"{{ category.thumb }}\"
\t\t\t\t\t\t\t\t\t\t     alt=\"{{ category.name }}\"
\t\t\t\t\t\t\t\t\t\t     class=\"w-[150px] h-[150px] object-contain
                                                max-[1399px]:h-[65px] max-[1399px]:w-[65px]
                                                max-[1199px]:h-[50px] max-[1199px]:w-[50px]\">
\t\t\t\t\t\t\t\t\t{% else %}
\t\t\t\t\t\t\t\t\t\t<img src=\"extension/blueberry/catalog/view/img/no_image.png\"
\t\t\t\t\t\t\t\t\t\t     alt=\"{{ category.name }}\"
\t\t\t\t\t\t\t\t\t\t     class=\"w-[150px] h-[150px] object-contain
                                                max-[1399px]:h-[65px] max-[1399px]:w-[65px]
                                                max-[1199px]:h-[50px] max-[1199px]:w-[50px]\">
\t\t\t\t\t\t\t\t\t{% endif %}
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t<!-- Category Content -->
\t\t\t\t\t\t\t\t<div class=\"category-sub-contact\">
\t\t\t\t\t\t\t\t\t<h5 class=\"mb-[2px] text-[16px] font-quicksand text-[#3d4750] font-semibold tracking-[0.03rem] leading-[1.2] h-[35px]\">
\t\t\t\t\t\t\t\t\t\t<a href=\"{{ category.href }}\"
\t\t\t\t\t\t\t\t\t\t   class=\"font-Poppins text-[16px] font-medium leading-[1.2] tracking-[0.03rem] text-[#3d4750] capitalize hover:text-[#6c7fd8] transition-all duration-300\">
\t\t\t\t\t\t\t\t\t\t\t{{ category.name }}
\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t</h5>
\t\t\t\t\t\t\t\t\t{% if category.product_count is defined %}
\t\t\t\t\t\t\t\t\t\t<p class=\"font-Poppins text-[13px] text-[#686e7d] leading-[25px] font-light tracking-[0.03rem]\">
\t\t\t\t\t\t\t\t\t\t\t{{ category.product_count }} items
\t\t\t\t\t\t\t\t\t\t</p>
\t\t\t\t\t\t\t\t\t{% endif %}
\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t{% endfor %}

\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</div>
\t\t</div>
\t</section>

\t<div class=\"grid grid-cols-12 gap-6\">

\t\t{% if column_left %}
\t\t\t<aside id=\"mobile_filter_content_top\" class=\"col-span-12 lg:col-span-3 hidden lg:block sticky top-20 self-start\">
\t\t\t\t<div class=\"w-full\">
                    <div id=\"compare-widget\" class=\"bb-pro-list-top mb-[24px] rounded-[20px] flex bg-[#f8f8fb] border-[1px] border-solid border-[#eee] justify-between{% if compare_count <= 0 %} hidden{% endif %}\">
                        <div class=\"flex lg:flex-wrap justify-between w-full\">
                              <a href=\"{{ compare }}\"
                                  id=\"compare-total\"
                                  class=\"inline-flex items-center gap-2 px-4 py-4 text-dark rounded-md transition duration-200\">
                                      <i class=\"ri-arrow-left-right-line text-lg\"></i>
                                      <span class=\"hidden xl:inline\" id=\"compare-total-text\">
                                          {{ text_compare }}
                                      </span>
                              </a>
                        </div>
                    </div>
                </div>
\t\t\t\t<div id=\"column_left_content\" class=\"bb-shop-wrap bg-[#f8f8fb] border border-solid border-[#eee] rounded-[20px] p-[20px]\">
\t\t\t\t{% if price_range is defined and price_range.max > 0 %}
\t\t\t\t\t\t<div class=\"rounded-xl border border-gray-200 bg-white p-4 mb-5\">
\t\t\t\t\t\t\t<div class=\"mb-2 flex items-center justify-between\">
\t\t\t\t\t\t\t\t<h3 class=\"font-quicksand text-base font-bold text-[#3d4750]\">Price Range</h3>
\t\t\t\t\t\t\t\t<span class=\"rounded-full bg-[#6c7fd8]/10 px-2 py-0.5 text-[10px] font-semibold text-[#6c7fd8]\">Filter</span>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t<div class=\"mb-2\">
\t\t\t\t\t\t\t\t<div id=\"slider-range\"
\t\t\t\t\t\t\t\t     data-min=\"{{ price_range.min|default(0) }}\"
\t\t\t\t\t\t\t\t     data-max=\"{{ price_range.max|default(0) }}\"
\t\t\t\t\t\t\t\t     data-value-min=\"{{ price_min|default('') }}\"
\t\t\t\t\t\t\t\t     data-value-max=\"{{ price_max|default('') }}\"></div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t<div class=\"mb-2\">
\t\t\t\t\t\t\t\t<input id=\"amount\" type=\"text\" readonly class=\"h-8 w-full rounded-lg border border-gray-200 bg-gray-50 px-3 text-center text-sm font-semibold text-gray-700 outline-none\">
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t<div class=\"flex gap-2\">
\t\t\t\t\t\t\t\t<button id=\"apply-price\" type=\"button\" class=\"flex-1 rounded-lg bg-[#6c7fd8] px-3 py-1 text-sm font-medium text-white transition hover:bg-[#5b6ecc]\">Apply</button>
\t\t\t\t\t\t\t\t<button id=\"reset-price\" type=\"button\" class=\"rounded-lg border border-[#6c7fd8] px-4 py-1 text-sm font-medium text-[#6c7fd8] transition hover:bg-[#6c7fd8] hover:text-white\">Reset</button>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t{% endif %}
\t\t\t\t\t{{ column_left }}
\t\t\t\t</div>
\t\t\t</aside>
\t\t{% endif %}

\t\t<div class=\"
            {% if column_left and column_right %}
                col-span-12 lg:col-span-6
            {% elseif column_left or column_right %}
                col-span-12 lg:col-span-9
            {% else %}
                col-span-12
            {% endif %}
        \">
\t\t\t<div id=\"category-products\">
\t\t\t\t{{ category_items }}
\t\t\t</div>

\t\t</div>

\t\t{% if column_right %}
\t\t\t<aside class=\"col-span-12 lg:col-span-3\">
\t\t\t\t{{ column_right }}
\t\t\t</aside>
\t\t{% endif %}

\t</div>

\t{{ content_bottom }}

\t<div class=\"bb-mobile-filter-overlay hidden w-full h-screen fixed top-[0] left-[0] bg-[#000000cc] z-[16]\"></div>
\t<div id=\"bb-mobile-filter\" class=\"bb-mobile-filter transition-all duration-[0.3s] ease-in-out w-[340px] h-full pt-[15px] px-[20px] pb-[20px] fixed top-[0] right-[auto] left-[0] bg-[#fff] translate-x-[-100%] flex flex-col z-[17] overflow-auto max-[480px]:w-[300px]\">
\t\t<div class=\"bb-menu-title w-full pb-[10px] flex flex-wrap justify-between\">
\t\t\t<span class=\"menu_title font-Poppins flex items-center text-[16px] text-[#3d4750] font-semibold leading-[26px] tracking-[0.02rem]\">My Filter</span>
\t\t\t<button type=\"button\" class=\"bb-close-common-btn bb-close-filter transition-all duration-[0.3s] ease-in-out w-[25px] h-[25px] absolute top-[15px] right-[-0px] bg-[#e04e4eb3] rounded-[10px] cursor-pointer hover:bg-[#e04e4e]\" title=\"Close\"></button>
\t\t</div>
\t\t<div id=\"column_left_content_show\" class=\"bb-filter-inner\">
\t\t</div>
\t</div>

</div>
{{ footer }}
", "extension/blueberry/catalog/view/template/product/category.twig", "D:\\XAMPP\\htdocs\\final-demo\\extension\\blueberry\\catalog\\view\\template\\product\\category.twig");
    }
}
