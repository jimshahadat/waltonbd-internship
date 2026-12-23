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

/* extension/blueberry/catalog/view/template/product/product.twig */
class __TwigTemplate_bf0c1a102247283764235331f3c63e38 extends Template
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
<div id=\"product-info\" class=\"max-w-[1320px] mx-auto px-0 lg:px-4\">
\t<!-- Breadcrumb -->
\t<section class=\"section-breadcrumb mb-[20px] max-[1199px]:mb-[15px] border-b border-solid border-[#eee] bg-[#f8f8fb]\">
\t\t<div class=\"flex flex-wrap justify-between relative items-center mx-auto min-[1400px]:max-w-[1320px] min-[1200px]:max-w-[1140px] min-[992px]:max-w-[960px] min-[768px]:max-w-[720px] min-[576px]:max-w-[540px]\">
\t\t\t<div class=\"flex flex-wrap w-full\">
\t\t\t\t<div class=\"w-full px-[12px]\">
\t\t\t\t\t<div class=\"flex flex-wrap w-full bb-breadcrumb-inner m-0 py-[10px] items-center\">
\t\t\t\t\t\t<!-- Breadcrumb List -->
\t\t\t\t\t\t<div class=\"w-full px-[12px]\">
\t\t\t\t\t\t\t<ul class=\"bb-breadcrumb-list mx-[-5px] flex justify-start max-[767px]:justify-center flex-wrap\">
\t\t\t\t\t\t\t\t<li class=\"bb-breadcrumb-item text-[14px] font-normal px-[5px]\"><a href=\"";
        // line 12
        yield ($context["base"] ?? null);
        yield "\" class=\"font-Poppins text-[14px] leading-[28px] tracking-[0.03rem] font-semibold text-[#686e7d]\"> Home</a></li>
\t\t\t\t\t\t\t\t";
        // line 13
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
            // line 14
            yield "\t\t\t\t\t\t\t\t\t";
            if ( !CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "first", [], "any", false, false, false, 14)) {
                // line 15
                yield "\t\t\t\t\t\t\t\t\t\t<li class=\"text-[14px] font-normal px-[5px]\">
\t\t\t\t\t\t\t\t\t\t\t<i class=\"ri-arrow-right-double-fill text-[14px] font-semibold leading-[28px]\"></i>
\t\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t";
            }
            // line 19
            yield "\t\t\t\t\t\t\t\t\t<li class=\"bb-breadcrumb-item px-[5px]\">
\t\t\t\t\t\t\t\t\t\t";
            // line 20
            if (CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "last", [], "any", false, false, false, 20)) {
                // line 21
                yield "\t\t\t\t\t\t\t\t\t\t\t<span class=\"font-Poppins text-[#686e7d] text-[14px] leading-[28px] font-normal tracking-[0.03rem]\">
                                              ";
                // line 22
                yield CoreExtension::getAttribute($this->env, $this->source, $context["breadcrumb"], "text", [], "any", false, false, false, 22);
                yield "
                                          </span>
\t\t\t\t\t\t\t\t\t\t";
            } else {
                // line 25
                yield "\t\t\t\t\t\t\t\t\t\t\t<a href=\"";
                yield CoreExtension::getAttribute($this->env, $this->source, $context["breadcrumb"], "href", [], "any", false, false, false, 25);
                yield "\"
\t\t\t\t\t\t\t\t\t\t\t   class=\"font-Poppins text-[14px] leading-[28px] tracking-[0.03rem] font-semibold text-[#686e7d] hover:text-[#6c7fd8] transition-all duration-300\">
\t\t\t\t\t\t\t\t\t\t\t\t";
                // line 27
                yield CoreExtension::getAttribute($this->env, $this->source, $context["breadcrumb"], "text", [], "any", false, false, false, 27);
                yield "
\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t";
            }
            // line 30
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
        // line 32
        yield "\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</div>
\t\t</div>
\t</section>
\t<div class=\"w-full\">
\t\t";
        // line 41
        yield "\t\t<div id=\"content1\" class=\"w-full\">
\t\t\t";
        // line 42
        yield ($context["content_top"] ?? null);
        yield "
\t\t\t<section class=\"section-product py-[10px]\">
\t\t\t\t<div class=\"flex flex-wrap justify-between relative items-center mx-auto min-[1400px]:max-w-[1320px] min-[1200px]:max-w-[1140px] min-[992px]:max-w-[960px] min-[768px]:max-w-[720px] min-[576px]:max-w-[540px]\">
\t\t\t\t\t<div class=\"flex flex-wrap w-full\">
\t\t\t\t\t\t<div class=\"w-full px-[12px] mb-3\">
\t\t\t\t\t\t\t<div class=\"bb-single-pro mb-[10px]\">
\t\t\t\t\t\t\t\t<div class=\"flex flex-wrap mx-[-12px]\">
\t\t\t\t\t\t\t\t\t<div class=\"min-[992px]:w-[41.66%] h-full w-full px-[12px] mb-[10px]\">
\t\t\t\t\t\t\t\t\t\t<div class=\"single-pro-slider h-full sticky top-[0] p-[15px] border-[1px] border-solid border-[#eee] rounded-[24px] max-[991px]:max-w-[500px] max-[991px]:m-auto\">
\t\t\t\t\t\t\t\t\t\t\t";
        // line 51
        if ((($context["thumb"] ?? null) || ($context["images"] ?? null))) {
            // line 52
            yield "\t\t\t\t\t\t\t\t\t\t\t\t<!-- Main Images -->
\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"single-product-cover\">
\t\t\t\t\t\t\t\t\t\t\t\t\t";
            // line 54
            if (($context["thumb"] ?? null)) {
                // line 55
                yield "\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"single-slide zoom-image-hover rounded-tl-[15px] rounded-tr-[15px]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<img
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tsrc=\"";
                // line 57
                yield ($context["thumb"] ?? null);
                yield "\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\ttitle=\"";
                // line 58
                yield ($context["heading_title"] ?? null);
                yield "\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\talt=\"";
                // line 59
                yield ($context["heading_title"] ?? null);
                yield "\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tclass=\"w-full rounded-tl-[15px] rounded-tr-[15px]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t";
            }
            // line 63
            yield "\t\t\t\t\t\t\t\t\t\t\t\t\t";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["images"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["image"]) {
                // line 64
                yield "\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"single-slide zoom-image-hover rounded-tl-[15px] rounded-tr-[15px]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<img
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tsrc=\"";
                // line 66
                yield CoreExtension::getAttribute($this->env, $this->source, $context["image"], "thumb", [], "any", false, false, false, 66);
                yield "\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\ttitle=\"";
                // line 67
                yield ($context["heading_title"] ?? null);
                yield "\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\talt=\"";
                // line 68
                yield ($context["heading_title"] ?? null);
                yield "\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tclass=\"w-full rounded-tl-[15px] rounded-tr-[15px]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['image'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 72
            yield "\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"single-nav-thumb w-full overflow-hidden\">
\t\t\t\t\t\t\t\t\t\t\t\t\t";
            // line 74
            if (($context["thumb"] ?? null)) {
                // line 75
                yield "\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"single-slide px-[10px] block\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<img
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tsrc=\"";
                // line 77
                yield ($context["thumb"] ?? null);
                yield "\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\ttitle=\"";
                // line 78
                yield ($context["heading_title"] ?? null);
                yield "\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\talt=\"";
                // line 79
                yield ($context["heading_title"] ?? null);
                yield "\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tclass=\"w-full border border-solid border-transparent transition-all duration-300 cursor-pointer rounded-[15px]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t";
            }
            // line 83
            yield "\t\t\t\t\t\t\t\t\t\t\t\t\t";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["images"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["image"]) {
                // line 84
                yield "\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"single-slide px-[10px] block\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<img
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tsrc=\"";
                // line 86
                yield CoreExtension::getAttribute($this->env, $this->source, $context["image"], "thumb", [], "any", false, false, false, 86);
                yield "\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\ttitle=\"";
                // line 87
                yield ($context["heading_title"] ?? null);
                yield "\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\talt=\"";
                // line 88
                yield ($context["heading_title"] ?? null);
                yield "\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tclass=\"w-full border border-solid border-transparent transition-all duration-300 cursor-pointer rounded-[15px]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['image'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 92
            yield "\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t";
        }
        // line 94
        yield "\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t<div class=\"min-[992px]:w-[33.33%] w-full px-[12px] mb-[24px]\">
\t\t\t\t\t\t\t\t\t\t<div class=\"bb-single-pro-contact\">
\t\t\t\t\t\t\t\t\t\t\t<div class=\"bb-sub-title mb-[10px]\">
\t\t\t\t\t\t\t\t\t\t\t\t<h4 class=\"font-quicksand text-[22px] tracking-[0.03rem] font-bold leading-[1.2] text-[#3d4750]\">";
        // line 99
        yield ($context["model"] ?? null);
        yield "</h4>
\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t<ul class=\"space-y-2\">
\t\t\t\t\t\t\t\t\t\t\t\t";
        // line 102
        if (($context["short_description_attribute"] ?? null)) {
            // line 103
            yield "\t\t\t\t\t\t\t\t\t\t\t\t\t";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["short_description_attribute"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["attribute"]) {
                // line 104
                yield "\t\t\t\t\t\t\t\t\t\t\t\t\t\t<li class=\"flex items-center gap-3 rounded-lg border border-gray-100 bg-gray-50 px-4 py-3 transition-all duration-200 hover:border-[#6c7fd8] hover:bg-[#f7f8ff]\">

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"mt-1 h-3 w-3 rounded-full bg-[#6c7fd8] shrink-0\"></span>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"text-[15px] leading-6\">
\t\t\t                                                   <span class=\"text-[#3d4750]\">
\t\t\t                                                      ";
                // line 110
                yield CoreExtension::getAttribute($this->env, $this->source, $context["attribute"], "name", [], "any", false, false, false, 110);
                yield "
\t\t\t                                                   </span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"text-[#686e7d]\">
\t\t\t                                                      : ";
                // line 113
                yield Twig\Extension\CoreExtension::nl2br($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["attribute"], "text", [], "any", false, false, false, 113), "html", null, true));
                yield "
\t\t\t                                                   </span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t\t\t\t\t";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['attribute'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 119
            yield "\t\t\t\t\t\t\t\t\t\t\t\t";
        }
        // line 120
        yield "\t\t\t\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t\t\t\t\t";
        // line 121
        if (($context["price"] ?? null)) {
            // line 122
            yield "\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"bb-single-price-wrap flex justify-between py-[10px]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"bb-single-price py-[15px]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t";
            // line 124
            if ( !($context["special"] ?? null)) {
                // line 125
                yield "\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"price mb-[8px]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<h5 class=\"font-quicksand leading-[1.2] tracking-[0.03rem] text-[20px] font-extrabold text-[#3d4750]\">";
                // line 126
                yield ($context["price"] ?? null);
                yield " 
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t";
                // line 127
                if (($context["tax_class_id"] ?? null)) {
                    // line 128
                    yield "\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span>+ VAT</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t";
                }
                // line 130
                yield "\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</h5>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t";
            } else {
                // line 133
                yield "\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"mrp\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<p class=\"font-Poppins text-[16px] font-light text-[#686e7d] leading-[28px] tracking-[0.03rem]\">M.S.R.P. : <span class=\"text-[15px] line-through\">";
                // line 134
                yield ($context["special"] ?? null);
                yield "</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t";
                // line 135
                if (($context["tax_class_id"] ?? null)) {
                    // line 136
                    yield "\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span>+ VAT</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t";
                }
                // line 138
                yield "\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</p>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t";
            }
            // line 141
            yield "\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t";
        }
        // line 144
        yield "

\t\t\t\t\t\t\t\t\t\t\t ";
        // line 146
        if (($context["variant_groups"] ?? null)) {
            // line 147
            yield "                                 <div id=\"bb-variant-groups\" class=\"mb-[15px]\">
                                    ";
            // line 148
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["variant_groups"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["group"]) {
                // line 149
                yield "                                    <div class=\"bb-variant-group mb-[12px]\">
                                       <label class=\"form-label font-semibold text-[#3d4750] block mb-[8px]\">";
                // line 150
                yield CoreExtension::getAttribute($this->env, $this->source, $context["group"], "name", [], "any", false, false, false, 150);
                yield "</label>
                                       <div class=\"flex flex-wrap gap-2\">
                                          ";
                // line 152
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["group"], "value", [], "any", false, false, false, 152));
                foreach ($context['_seq'] as $context["_key"] => $context["value"]) {
                    // line 153
                    yield "                                          <button type=\"button\"
                                             data-option-id=\"";
                    // line 154
                    yield CoreExtension::getAttribute($this->env, $this->source, $context["group"], "product_option_id", [], "any", false, false, false, 154);
                    yield "\"
                                             data-value-id=\"";
                    // line 155
                    yield CoreExtension::getAttribute($this->env, $this->source, $context["value"], "product_option_value_id", [], "any", false, false, false, 155);
                    yield "\"
                                             class=\"bb-variant-swatch";
                    // line 156
                    if (CoreExtension::getAttribute($this->env, $this->source, $context["value"], "active", [], "any", false, false, false, 156)) {
                        yield " bb-active border-[#6c7fd8] bg-[#f7f8ff]";
                    } else {
                        yield " border-[#eee]";
                    }
                    yield " flex items-center gap-2 px-3 py-2 rounded-lg border text-[13px] text-[#3d4750] hover:border-[#6c7fd8] transition-all duration-200\">
                                             ";
                    // line 157
                    if (CoreExtension::getAttribute($this->env, $this->source, $context["value"], "image", [], "any", false, false, false, 157)) {
                        // line 158
                        yield "                                             <img src=\"";
                        yield CoreExtension::getAttribute($this->env, $this->source, $context["value"], "image", [], "any", false, false, false, 158);
                        yield "\" alt=\"";
                        yield CoreExtension::getAttribute($this->env, $this->source, $context["value"], "name", [], "any", false, false, false, 158);
                        yield "\" class=\"w-[24px] h-[24px] object-contain rounded\">
                                             ";
                    }
                    // line 160
                    yield "                                             <span>";
                    yield CoreExtension::getAttribute($this->env, $this->source, $context["value"], "name", [], "any", false, false, false, 160);
                    yield "</span>
                                             <span class=\"bb-variant-swatch-price text-[11px] text-[#6c7fd8] font-semibold\" style=\"display:none;\"></span>
                                          </button>
                                          ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['value'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 164
                yield "                                       </div>
                                    </div>
                                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['group'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 167
            yield "                                 </div>
                                 <script type=\"application/json\" id=\"bb-variant-combos\">";
            // line 168
            yield json_encode(($context["variant_combos"] ?? null));
            yield "</script>
                                 ";
        }
        // line 170
        yield "


\t\t\t\t\t\t\t\t\t\t\t<div class=\"mt-6\">
\t\t\t\t\t\t\t\t\t\t\t\t<button type=\"button\"
\t\t\t\t\t\t\t\t\t\t\t\t\tid=\"buyFromBtn\"
\t\t\t\t\t\t\t\t\t\t\t\t\tclass=\"flex w-full items-center justify-center gap-2 rounded-xl border-2 border-[#6c7fd8] py-3 font-semibold text-[#6c7fd8] transition-all duration-300 hover:bg-[#6c7fd8] hover:text-white\">

\t\t\t\t\t\t\t\t\t\t\t\t\t<svg xmlns=\"http://www.w3.org/2000/svg\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\tclass=\"h-5 w-5\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\tfill=\"none\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\tviewBox=\"0 0 24 24\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\tstroke=\"currentColor\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<path stroke-linecap=\"round\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tstroke-linejoin=\"round\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tstroke-width=\"2\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\td=\"M9 17H6a2 2 0 01-2-2V7a2 2 0 012-2h8a2 2 0 012 2v2h2.586a1 1 0 01.707.293l2.414 2.414A1 1 0 0122 12.414V15a2 2 0 01-2 2h-1M9 17a2 2 0 104 0m-4 0a2 2 0 104 0m5 0a2 2 0 104 0\"/>
\t\t\t\t\t\t\t\t\t\t\t\t\t</svg>

\t\t\t\t\t\t\t\t\t\t\t\t\tBuy From
\t\t\t\t\t\t\t\t\t\t\t\t</button>
\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t<div id=\"buyPopup\"
\t\t\t\t\t\t\t\t\t\t\t\tclass=\"fixed inset-0 z-[9999] hidden items-center justify-center bg-black/50 p-4\">

\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"relative w-full max-w-4xl rounded-2xl bg-white p-6 shadow-2xl\">
\t\t\t\t\t\t\t\t\t\t\t\t\t<button id=\"closePopup\" type=\"button\" class=\"bb-close-modal transition-all duration-[0.3s] ease-in-out w-[16px] h-[20px] absolute top-[-5px] right-[27px] bg-[#e04e4eb3] rounded-[10px] cursor-pointer hover:bg-[#e04e4e]\" title=\"Close\"></button>

\t\t\t\t\t\t\t\t\t\t\t\t\t<!-- OPTIONS -->
\t\t\t\t\t\t\t\t\t\t\t\t\t<div id=\"buyOptions\" class=\"grid grid-cols-1 gap-3 ";
        // line 200
        if (($context["b2b_contacts"] ?? null)) {
            yield "sm:grid-cols-3";
        } else {
            yield "sm:grid-cols-2";
        }
        yield "\">

\t\t\t\t\t\t\t\t\t\t\t\t\t\t<button id=\"plazaBtn\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tclass=\"rounded-xl border p-4 text-left transition hover:border-[#6c7fd8] hover:bg-[#f5f7ff]\">

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"mb-2 text-lg\">🛒</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"font-semibold text-gray-800\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tBuy From Plaza
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"mt-1 text-xs text-gray-500\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tPurchase online
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t</button>


\t\t\t\t\t\t\t\t\t\t\t\t\t\t<button id=\"distributorBtn\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tclass=\"rounded-xl border p-4 text-left transition hover:border-green-500 hover:bg-green-50\">

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"mb-2 text-lg\">🚚</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"font-semibold text-gray-800\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tBuy From Distributor
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"mt-1 text-xs text-gray-500\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tFind distributor
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t</button>


\t\t\t\t\t\t\t\t\t\t\t\t\t\t";
        // line 234
        if (($context["b2b_contacts"] ?? null)) {
            // line 235
            yield "\t\t\t\t\t\t\t\t\t\t\t\t\t\t<button id=\"b2bBtn\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tclass=\"rounded-xl border p-4 text-left transition hover:border-purple-500 hover:bg-purple-50\">

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"mb-2 text-lg\">🏢</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"font-semibold text-gray-800\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tB2B
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"mt-1 text-xs text-gray-500\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tBusiness purchase
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t</button>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t";
        }
        // line 250
        yield "
\t\t\t\t\t\t\t\t\t\t\t\t\t</div>


\t\t\t\t\t\t\t\t\t\t\t\t\t<!-- DISTRIBUTOR -->
\t\t\t\t\t\t\t\t\t\t\t\t\t<div id=\"distributorForm\" class=\"hidden\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"flex justify-between\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t  <div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<h4 class=\"mb-4 font-bold text-gray-800\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tFind Distributor
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</h4>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t  </div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<button
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\ttype=\"button\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tclass=\"backBtn mb-4 inline-flex items-center gap-2 rounded-lg border border-[#6c7fd8] bg-white px-4 py-2 text-sm font-semibold text-[#6c7fd8] transition-all duration-300 hover:bg-[#6c7fd8] hover:text-white\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<i class=\"ri-arrow-left-line\"></i>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tBack
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</button>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"grid grid-cols-1 gap-3 md:grid-cols-3\">

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t";
        // line 273
        yield "\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"bb-select-inner\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"custom-select py-3 px-2 text-sm text-[#777] relative rounded-xl border focus:border-[#6c7fd8]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<select id=\"distributor-district\" name=\"distributor_district\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<option value=\"\" selected disabled>Select Your District</option>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t";
        // line 278
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["districts"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["district"]) {
            // line 279
            yield "\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<option value=\"";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["district"], "district", [], "any", false, false, false, 279);
            yield "\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t";
            // line 280
            yield CoreExtension::getAttribute($this->env, $this->source, $context["district"], "district", [], "any", false, false, false, 280);
            yield "
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</option>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['district'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 283
        yield "\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</select>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t";
        // line 287
        yield "\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"bb-select-inner\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"custom-select py-3 px-2 text-sm text-[#777] relative rounded-xl border focus:border-[#6c7fd8]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<select id=\"distributor-area\" disabled>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<option value=\"\" selected disabled>Select Your Area</option>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</select>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t";
        // line 295
        yield "\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"bb-select-inner\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"custom-select py-3 px-2 text-sm text-[#777] relative rounded-xl border focus:border-[#6c7fd8]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<select id=\"distributor-list\" disabled>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<option value=\"\" selected disabled>Select Distributor</option>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</select>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div  id=\"distributor-details\" class=\"mt-4 rounded-xl border border-[#e6e9f2] bg-[#f8f9ff] p-4 hidden\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"mb-3 flex items-center gap-2\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"flex h-9 w-9 items-center justify-center rounded-lg bg-[#6c7fd8]/10 text-[#6c7fd8]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<svg xmlns=\"http://www.w3.org/2000/svg\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tclass=\"h-5 w-5\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tfill=\"none\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tviewBox=\"0 0 24 24\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tstroke=\"currentColor\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<path stroke-linecap=\"round\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tstroke-linejoin=\"round\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tstroke-width=\"2\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\td=\"M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0H5m14 0h2m-2 0h-2M9 7h1m-1 4h1m4-4h1m-1 4h1M9 21v-4h6v4\"/>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</svg>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<h4 class=\"font-bold text-gray-800\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tDistributor Information
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</h4>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"space-y-2 text-sm\">

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"font-semibold text-gray-600\">Name :</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span id=\"distributor-name\" class=\"font-bold text-gray-800\"></span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"font-semibold text-gray-600\">Address :</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span id=\"distributor-address\" class=\"text-gray-700\"></span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"font-semibold text-gray-600\">Mobile :</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<a id=\"distributor-mobile\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\thref=\"#\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tclass=\"font-semibold text-[#6c7fd8] hover:underline\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"mt-4 border-t border-[#e1e4ee] pt-3 text-xs leading-5 text-gray-600\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tপণ্য ক্রয়ের জন্য ডিস্ট্রিবিউটরের সাথে সরাসরি ফোনে যোগাযোগ করতে পারেন
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tঅথবা তথ্য এবং পরামর্শের জন্য কল করুন
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<a href=\"tel:08000016267\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tclass=\"font-bold text-[#6c7fd8]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t০৮০০০০১৬২৬৭
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t(টোল ফ্রী) অথবা
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<a href=\"tel:16267\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tclass=\"font-bold text-[#6c7fd8]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t১৬২৬৭
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tনম্বরে।
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t</div>


\t\t\t\t\t\t\t\t\t\t\t\t\t
\t\t\t\t\t\t\t\t\t\t\t\t\t<!-- B2B -->
\t\t\t\t\t\t\t\t\t\t\t\t\t<div id=\"b2bForm\" class=\"hidden\">
\t\t\t\t\t\t\t\t\t\t\t\t\t <div class=\"flex justify-between\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<h4 class=\"mb-4 font-bold text-gray-800\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tB2B Contact
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</h4>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<button
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\ttype=\"button\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tclass=\"backBtn mb-4 inline-flex items-center gap-2 rounded-lg border border-[#6c7fd8] bg-white px-4 py-2  text-sm font-semibold text-[#6c7fd8] transition-all duration-300 hover:bg-[#6c7fd8] hover:text-white\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<i class=\"ri-arrow-left-line\"></i>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tBack
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</button>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<!-- B2B Information -->
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"max-h-[400px] overflow-y-auto rounded-2xl border border-gray-200 bg-gray-50 p-5\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"grid grid-cols-1 md:grid-cols-2 gap-5 text-sm text-gray-700\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t";
        // line 379
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["b2b_contacts"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["b2b_contact"]) {
            // line 380
            yield "\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"rounded-xl bg-white p-4 shadow-sm\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<h6 class=\"mb-3 font-bold uppercase text-[#6c7fd8]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t";
            // line 382
            yield CoreExtension::getAttribute($this->env, $this->source, $context["b2b_contact"], "label", [], "any", false, false, false, 382);
            yield "
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</h6>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"space-y-2 break-words leading-6 [*&*_a]:break-all [*&*_a]:text-[#6c7fd8] [*&*_a:hover]:underline [*&*_b]:text-gray-900 [*&*_strong]:text-gray-900\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t";
            // line 385
            yield CoreExtension::getAttribute($this->env, $this->source, $context["b2b_contact"], "contact_details", [], "any", false, false, false, 385);
            yield "
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['b2b_contact'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 389
        yield "\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t</div>



\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t<script>
\t\t\t\t\t\t\t\t\t\t\t\$(function () {

\t\t\t\t\t\t\t\t\t\t\t\t\$('#buyFromBtn').click(function () {
\t\t\t\t\t\t\t\t\t\t\t\t\t\$('#buyPopup').removeClass('hidden').addClass('flex');
\t\t\t\t\t\t\t\t\t\t\t\t});

\t\t\t\t\t\t\t\t\t\t\t\t\$('#closePopup').click(function () {
\t\t\t\t\t\t\t\t\t\t\t\t\t\$('#buyPopup').addClass('hidden').removeClass('flex');
\t\t\t\t\t\t\t\t\t\t\t\t});

\t\t\t\t\t\t\t\t\t\t\t\t\$('#buyPopup').click(function (e) {
\t\t\t\t\t\t\t\t\t\t\t\t\tif (e.target === this) {
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\$('#buyPopup').addClass('hidden').removeClass('flex');
\t\t\t\t\t\t\t\t\t\t\t\t\t}
\t\t\t\t\t\t\t\t\t\t\t\t});

\t\t\t\t\t\t\t\t\t\t\t\t\$('#plazaBtn').click(function () {
\t\t\t\t\t\t\t\t\t\t\t\t\twindow.open('https://waltonplaza.com.bd', '_blank');
\t\t\t\t\t\t\t\t\t\t\t\t});

\t\t\t\t\t\t\t\t\t\t\t\t\$('#distributorBtn').click(function () {
\t\t\t\t\t\t\t\t\t\t\t\t\t\$('#buyOptions').addClass('hidden');
\t\t\t\t\t\t\t\t\t\t\t\t\t\$('#distributorForm').removeClass('hidden');
\t\t\t\t\t\t\t\t\t\t\t\t});

\t\t\t\t\t\t\t\t\t\t\t\t\$('#b2bBtn').click(function () {
\t\t\t\t\t\t\t\t\t\t\t\t\t\$('#buyOptions').addClass('hidden');
\t\t\t\t\t\t\t\t\t\t\t\t\t\$('#b2bForm').removeClass('hidden');
\t\t\t\t\t\t\t\t\t\t\t\t});

\t\t\t\t\t\t\t\t\t\t\t\t\$('.backBtn').click(function () {
\t\t\t\t\t\t\t\t\t\t\t\t\t\$('#distributorForm, #b2bForm').addClass('hidden');
\t\t\t\t\t\t\t\t\t\t\t\t\t\$('#buyOptions').removeClass('hidden');
\t\t\t\t\t\t\t\t\t\t\t\t});

\t\t\t\t\t\t\t\t\t\t\t});
\t\t\t\t\t\t\t\t\t\t\t</script>

\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t";
        // line 570
        yield "\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t<div class=\"min-[992px]:w-[25%] w-full px-[12px] mb-[24px]\">
\t\t\t\t\t\t\t\t\t\t<div class=\"w-full\">
\t\t\t\t\t\t\t\t\t\t\t";
        // line 573
        yield ($context["related"] ?? null);
        yield "
\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t<div class=\"w-full max-w-[520px] rounded-2xl border border-gray-200 bg-white p-2 shadow-sm\">
\t\t\t\t\t\t\t\t\t\t\t<div class=\"flex items-center justify-between gap-2\">
\t\t\t\t\t\t\t\t\t\t\t\t<div>
\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"flex items-center gap-2\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"shrink-0\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<img src=\"extension/blueberry/catalog/view/img/bsti.png\" alt=\"BSTI Logo\" class=\"w-16 h-16 object-contain\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<!-- Text -->
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<h3 class=\"text-[12px] font-bold text-[#1d4ed8]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tBSTI Verified
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</h3>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"flex items-center gap-2\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"flex h-6 w-6 items-center justify-center rounded-full bg-[#1d4ed8] text-white text-xs\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t✓
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"font-semibold text-gray-800 text-sm\">100%</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"text-xs text-gray-500\">Authentic</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t<p class=\"text-[10px] text-center text-gray-500\">
\t\t\t\t\t\t\t\t\t\t\t\t\tScan the QR code
\t\t\t\t\t\t\t\t\t\t\t\t\tto verify authenticity
\t\t\t\t\t\t\t\t\t\t\t\t</p>
\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t<!-- QR Code -->
\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"shrink-0 rounded-2xl border border-gray-200 bg-white\">
\t\t\t\t\t\t\t\t\t\t\t\t\t<img src=\"extension/blueberry/catalog/view/img/sample-qr.png\" alt=\"BSTI QR\" class=\"w-[100px] h-[100px] object-contain\">
\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>


\t\t\t\t\t\t\t<div class=\"bb-single-pro-tab\">

\t\t\t\t\t\t\t\t<!-- Tabs Navigation -->
\t\t\t\t\t\t\t\t<div id=\"productTabSection\" class=\"w-full\">
\t\t\t\t\t\t\t\t\t<div class=\"flex flex-wrap border-b border-gray-200\">

\t\t\t\t\t\t\t\t\t\t<!-- Description -->
\t\t\t\t\t\t\t\t\t\t<button data-tab=\"description\"
\t\t\t\t\t\t\t\t\t\t        class=\"tab-btn relative px-5 py-3 text-[16px] font-medium text-[#6c7fd8] active-tab\">
\t\t\t\t\t\t\t\t\t\t\t";
        // line 623
        yield ($context["tab_description"] ?? null);
        yield "
\t\t\t\t\t\t\t\t\t\t\t<span class=\"tab-line\"></span>
\t\t\t\t\t\t\t\t\t\t\t<span class=\"tab-arrow\"></span>
\t\t\t\t\t\t\t\t\t\t</button>

\t\t\t\t\t\t\t\t\t\t";
        // line 628
        if (($context["attribute_groups"] ?? null)) {
            // line 629
            yield "\t\t\t\t\t\t\t\t\t\t\t<!-- Specification -->
\t\t\t\t\t\t\t\t\t\t\t<button data-tab=\"specification\"
\t\t\t\t\t\t\t\t\t\t\t        class=\"tab-btn relative px-5 py-3 text-[16px] font-medium text-[#686e7d]\">
\t\t\t\t\t\t\t\t\t\t\t\t";
            // line 632
            yield ($context["tab_attribute"] ?? null);
            yield "
\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"tab-line\"></span>
\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"tab-arrow\"></span>
\t\t\t\t\t\t\t\t\t\t\t</button>
\t\t\t\t\t\t\t\t\t\t";
        }
        // line 637
        yield "
\t\t\t\t\t\t\t\t\t\t<!-- Gallery -->
\t\t\t\t\t\t\t\t\t\t<button data-tab=\"gallery\" class=\"tab-btn relative px-5 py-3 text-[16px] font-medium text-[#686e7d]\">
\t\t\t\t\t\t\t\t\t\t\tPicture Gallery
\t\t\t\t\t\t\t\t\t\t\t<span class=\"tab-line\"></span>
\t\t\t\t\t\t\t\t\t\t\t<span class=\"tab-arrow\"></span>
\t\t\t\t\t\t\t\t\t\t</button>
\t\t\t\t\t\t\t\t\t\t<!-- Video Gallery -->
\t\t\t\t\t\t\t\t\t\t<button data-tab=\"videos\" class=\"tab-btn relative px-5 py-3 text-[16px] font-medium text-[#686e7d]\">
\t\t\t\t\t\t\t\t\t\t\tVideo Gallery
\t\t\t\t\t\t\t\t\t\t\t<span class=\"tab-line\"></span>
\t\t\t\t\t\t\t\t\t\t\t<span class=\"tab-arrow\"></span>
\t\t\t\t\t\t\t\t\t\t</button>
\t\t\t\t\t\t\t\t\t\t<!-- Supports -->
\t\t\t\t\t\t\t\t\t\t<button data-tab=\"supports\" class=\"tab-btn relative px-5 py-3 text-[16px] font-medium text-[#686e7d]\">
\t\t\t\t\t\t\t\t\t\t\tSupport
\t\t\t\t\t\t\t\t\t\t\t<span class=\"tab-line\"></span>
\t\t\t\t\t\t\t\t\t\t\t<span class=\"tab-arrow\"></span>
\t\t\t\t\t\t\t\t\t\t</button>
\t\t\t\t\t\t\t\t\t\t<!-- Download -->
\t\t\t\t\t\t\t\t\t\t<button data-tab=\"download\" class=\"tab-btn relative px-5 py-3 text-[16px] font-medium text-[#686e7d]\">
\t\t\t\t\t\t\t\t\t\t\tDownload
\t\t\t\t\t\t\t\t\t\t\t<span class=\"tab-line\"></span>
\t\t\t\t\t\t\t\t\t\t\t<span class=\"tab-arrow\"></span>
\t\t\t\t\t\t\t\t\t\t</button>

\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t<!-- Tab Contents -->
\t\t\t\t\t\t\t\t\t<div class=\"pt-6\">

\t\t\t\t\t\t\t\t\t\t<!-- Description -->
\t\t\t\t\t\t\t\t\t\t<div id=\"description\" class=\"tab-content block\">
\t\t\t\t\t\t\t\t\t\t\t<div class=\"bb-inner-tabs border border-[#eee] p-[8px] lg:p-[20px] rounded-[20px]\">
\t\t\t\t\t\t\t\t\t\t\t\t<div style=\"position:relative;\">
\t\t\t\t\t\t\t\t\t\t\t\t\t<div id=\"bb-desc\" style=\"max-height:920px; overflow:hidden;\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t";
        // line 673
        yield ($context["description"] ?? null);
        yield "
\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t<div id=\"bb-desc-shadow\" style=\"position:absolute; bottom:0; left:0; width:100%; height:100px; background:linear-gradient(to bottom, rgba(255,255,255,0), rgba(255,255,255,1) 85%); pointer-events:none;\"></div>
\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"text-center mt-4\">
\t\t\t\t\t\t\t\t\t\t\t\t\t<button type=\"button\" onclick=\"document.getElementById('bb-desc').style.maxHeight='none'; document.getElementById('bb-desc-shadow').style.display='none'; this.style.display='none';\" class=\"px-6 py-2 border border-[#6c7fd8] text-[#6c7fd8] rounded-md font-semibold\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\tView More
\t\t\t\t\t\t\t\t\t\t\t\t\t</button>
\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t";
        // line 685
        if (($context["attribute_groups"] ?? null)) {
            // line 686
            yield "\t\t\t\t\t\t\t\t\t\t\t<!-- Specification -->
\t\t\t\t\t\t\t\t\t\t\t<div id=\"specification\" class=\"tab-content hidden\">
\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"bb-inner-tabs border border-[#eee] p-[8px] lg:p-[20px] rounded-[20px] overflow-x-auto\">

\t\t\t\t\t\t\t\t\t\t\t\t\t<table class=\"w-full border border-[#eee]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t";
            // line 691
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["attribute_groups"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["attribute_group"]) {
                // line 692
                yield "
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<thead>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<tr>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<th colspan=\"2\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t    class=\"bg-[#f8f8fb] p-3 text-left border border-[#eee] font-semibold\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t";
                // line 697
                yield CoreExtension::getAttribute($this->env, $this->source, $context["attribute_group"], "name", [], "any", false, false, false, 697);
                yield "
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</th>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</tr>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</thead>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<tbody>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t";
                // line 703
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["attribute_group"], "attribute", [], "any", false, false, false, 703));
                foreach ($context['_seq'] as $context["_key"] => $context["attribute"]) {
                    // line 704
                    yield "\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<tr>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<td class=\"p-3 border border-[#eee] w-[40%]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t";
                    // line 706
                    yield CoreExtension::getAttribute($this->env, $this->source, $context["attribute"], "name", [], "any", false, false, false, 706);
                    yield "
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</td>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<td class=\"p-3 border border-[#eee]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t";
                    // line 709
                    yield Twig\Extension\CoreExtension::nl2br($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["attribute"], "text", [], "any", false, false, false, 709), "html", null, true));
                    yield "
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</td>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</tr>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['attribute'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 713
                yield "\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</tbody>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['attribute_group'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 716
            yield "\t\t\t\t\t\t\t\t\t\t\t\t\t</table>

\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t";
        }
        // line 721
        yield "
\t\t\t\t\t\t\t\t\t\t<!-- Gallery -->
\t\t\t\t\t\t\t\t\t\t<div id=\"gallery\" class=\"tab-content hidden\">
\t\t\t\t\t\t\t\t\t\t\t<div class=\"bb-inner-tabs border border-[#eee] p-[8px] lg:p-[20px] rounded-[20px]\">
\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"information overflow-x-auto rounded-xl border border-gray-200\">

\t\t\t\t\t\t\t\t\t\t\t\t\t";
        // line 727
        if (($context["thumb"] ?? null)) {
            // line 728
            yield "\t\t\t\t\t\t\t\t\t\t\t\t\t\t<img src=\"";
            yield ($context["thumb"] ?? null);
            yield "\" alt=\"";
            yield ($context["heading_title"] ?? null);
            yield "\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t     class=\"w-full max-w-[800px] mx-auto\">
\t\t\t\t\t\t\t\t\t\t\t\t\t";
        }
        // line 731
        yield "
\t\t\t\t\t\t\t\t\t\t\t\t\t";
        // line 732
        if (($context["images"] ?? null)) {
            // line 733
            yield "\t\t\t\t\t\t\t\t\t\t\t\t\t\t";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["images"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["image"]) {
                // line 734
                yield "\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<img src=\"";
                yield CoreExtension::getAttribute($this->env, $this->source, $context["image"], "thumb", [], "any", false, false, false, 734);
                yield "\" alt=\"";
                yield ($context["heading_title"] ?? null);
                yield "\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t     class=\"w-full max-w-[800px] mx-auto\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['image'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 737
            yield "\t\t\t\t\t\t\t\t\t\t\t\t\t";
        }
        // line 738
        yield "
\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t<!-- Video -->
\t\t\t\t\t\t\t\t\t\t<div id=\"videos\" class=\"tab-content hidden\">
\t\t\t\t\t\t\t\t\t\t\t<div class=\"bb-inner-tabs border border-[#eee] p-[8px] lg:p-[20px] rounded-[20px]\">
\t\t\t\t\t\t\t\t\t\t\t\t<!-- Video Tutorial Section -->
\t\t\t\t\t\t\t\t\t\t\t\t<section class=\"py-8 lg:py-12\">
\t\t\t\t\t\t\t\t\t\t\t\t\t<!-- Video Grid -->
\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6\">

\t\t\t\t\t\t\t\t\t\t\t\t\t\t<!-- Video Card 1 -->
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"group bg-white rounded-3xl border border-gray-100 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-500 overflow-hidden\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"aspect-video overflow-hidden\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<iframe
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tclass=\"w-full h-full transform transition-transform duration-700 group-hover:scale-105\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tsrc=\"https://www.youtube.com/embed/f-NUHvKL6WM\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\ttitle=\"How to Use, Clean & Maintain the Walton WNR-6D6 Fridge Water Dispenser\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tallow=\"accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\treferrerpolicy=\"strict-origin-when-cross-origin\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tallowfullscreen>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</iframe>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<!-- Optional glossy overlay -->
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"pointer-events-none absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-700 bg-gradient-to-tr from-white/0 via-white/10 to-white/20\"></div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t<!-- Video Card 2 -->
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"group bg-white rounded-3xl border border-gray-100 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-500 overflow-hidden\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"aspect-video overflow-hidden\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<iframe
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tclass=\"w-full h-full transform transition-transform duration-700 group-hover:scale-105\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tsrc=\"https://www.youtube.com/embed/yMCbCMUBp4Y\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\ttitle=\"How to Operate Convertible Modes\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tallow=\"accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\treferrerpolicy=\"strict-origin-when-cross-origin\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tallowfullscreen>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</iframe>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<!-- Optional glossy overlay -->
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"pointer-events-none absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-700 bg-gradient-to-tr from-white/0 via-white/10 to-white/20\"></div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t<!-- Video Card 3 -->
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"group bg-white rounded-3xl border border-gray-100 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-500 overflow-hidden\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"aspect-video overflow-hidden\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<iframe
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tclass=\"w-full h-full transform transition-transform duration-700 group-hover:scale-105\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tsrc=\"https://www.youtube.com/embed/rTzN2lRv-nA\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\ttitle=\"How to Connect Wi-Fi\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tallow=\"accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\treferrerpolicy=\"strict-origin-when-cross-origin\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tallowfullscreen>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</iframe>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<!-- Optional glossy overlay -->
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"pointer-events-none absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-700 bg-gradient-to-tr from-white/0 via-white/10 to-white/20\"></div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t</section>


\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t<!-- Supports -->
\t\t\t\t\t\t\t\t\t\t<div id=\"supports\" class=\"tab-content hidden\">
\t\t\t\t\t\t\t\t\t\t\t<div class=\"bb-inner-tabs border border-[#eee] p-[8px] lg:p-[20px] rounded-[20px]\">
\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"w-full mx-auto rounded-3xl overflow-hidden border border-gray-200 shadow-lg bg-white font-Poppins\">

\t\t\t\t\t\t\t\t\t\t\t\t\t<!-- Main Header -->
\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"bg-gradient-to-r from-[#6c7fd8] to-[#4f46e5] px-8 py-6\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<h2 class=\"text-white text-[28px] font-bold tracking-wide uppercase\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tWarranty Information
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</h2>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<p class=\"text-white/80 text-[14px] mt-1\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tComplete coverage details for Residential & Commercial use
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</p>
\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t<!-- Warranty Cards -->
\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"grid md:grid-cols-2 gap-8 p-8\">

\t\t\t\t\t\t\t\t\t\t\t\t\t\t<!-- Residential -->
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"rounded-2xl border border-gray-200 shadow-sm overflow-hidden\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"bg-[#f3f4f6] px-6 py-4 border-b\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<h3 class=\"text-[#3d4750] text-[20px] font-bold\">Residential Use</h3>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"divide-y divide-gray-100\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"flex justify-between px-6 py-4 hover:bg-gray-50\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"font-medium text-[#3d4750]\">Replacement Guarantee</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"text-[#686e7d]\">1 Year</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"flex justify-between px-6 py-4 hover:bg-gray-50\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"font-medium text-[#3d4750]\">Main Parts (Compressor)</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"text-[#686e7d]\">12 Years</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"flex justify-between px-6 py-4 hover:bg-gray-50\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"font-medium text-[#3d4750]\">Door</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"text-[#686e7d]\">3 Years *</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"flex justify-between px-6 py-4 hover:bg-gray-50\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"font-medium text-[#3d4750]\">Spare Parts</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"text-[#686e7d]\">4 Years *</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"flex justify-between px-6 py-4 hover:bg-gray-50\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"font-medium text-[#3d4750]\">After Sales Service</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"text-[#686e7d]\">5 Years *</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t<!-- Commercial -->
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"rounded-2xl border border-gray-200 shadow-sm overflow-hidden\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"bg-[#f3f4f6] px-6 py-4 border-b\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<h3 class=\"text-[#3d4750] text-[20px] font-bold\">Commercial Use</h3>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"divide-y divide-gray-100\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"flex justify-between px-6 py-4 hover:bg-gray-50\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"font-medium text-[#3d4750]\">Main Parts (Compressor)</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"text-[#686e7d]\">4 Years</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"flex justify-between px-6 py-4 hover:bg-gray-50\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"font-medium text-[#3d4750]\">Door</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"text-[#686e7d]\">1 Year *</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"flex justify-between px-6 py-4 hover:bg-gray-50\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"font-medium text-[#3d4750]\">Spare Parts</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"text-[#686e7d]\">2 Years *</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"flex justify-between px-6 py-4 hover:bg-gray-50\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"font-medium text-[#3d4750]\">After Sales Service</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"text-[#686e7d]\">2 Years *</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t<!-- Exclusions -->
\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"px-8 pb-8\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"rounded-2xl border border-red-100 bg-red-50 p-6 mb-6\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<h3 class=\"text-[20px] font-bold text-red-600 mb-4\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tWarranty Does Not Cover:
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</h3>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"space-y-3 text-[15px] text-[#555] leading-[28px]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<p>• Any damage due to accident, electrical fault, natural causes, negligence or improper installation.</p>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<p>• Any damage or failure caused by unauthorized modification or alteration.</p>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<p>• Products with removed, distorted or unrecognized serial numbers.</p>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t<!-- Important Notice -->
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"rounded-2xl border border-yellow-200 bg-yellow-50 p-6\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<h3 class=\"text-[18px] font-bold text-[#3d4750] mb-3\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tImportant Notice
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</h3>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<p class=\"text-[15px] text-[#555] leading-[28px] mb-3\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tAuthority reserves the right to change, extend, correct, stop or cancel the warranty period without prior notice.
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</p>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<p class=\"text-[14px] italic text-[#777] leading-[26px]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t*Warranty covers manufacturing defects in products & workmanship only, subject to verification by company personnel.
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</p>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t<!-- Download -->
\t\t\t\t\t\t\t\t\t\t<div id=\"download\" class=\"tab-content hidden\">
\t\t\t\t\t\t\t\t\t\t\t<div class=\"bb-inner-tabs border border-[#eee] p-[8px] lg:p-[20px] rounded-[20px]\">
\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"py-6 text-center\">
\t\t\t\t\t\t\t\t\t\t\t\t\t<a
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\thref=\"https://waltonbd.com/user-manuals/refrigerator/side-by-side-manual-5th-version-06-10-25.pdf\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\ttarget=\"_blank\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\trel=\"noopener noreferrer\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tclass=\"inline-flex items-center gap-3 px-6 py-3 rounded-full
                                                               bg-[#6c7fd8] text-white font-semibold text-sm md:text-base
                                                               shadow-md hover:shadow-xl hover:-translate-y-1
                                                               hover:bg-[#5a6ecf]
                                                               transition-all duration-300 ease-in-out\"
\t\t\t\t\t\t\t\t\t\t\t\t\t>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<!-- Download Icon -->
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<svg xmlns=\"http://www.w3.org/2000/svg\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t     class=\"w-5 h-5\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t     fill=\"none\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t     viewBox=\"0 0 24 24\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t     stroke=\"currentColor\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t     stroke-width=\"2\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<path stroke-linecap=\"round\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t      stroke-linejoin=\"round\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t      d=\"M12 3v12m0 0l4-4m-4 4l-4-4m-6 8h16\"/>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</svg>
\t\t\t\t\t\t\t\t\t\t\t\t\t\tDownload User Manual
\t\t\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t</div>


\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</section>


\t\t\t";
        // line 960
        yield "\t\t\t";
        yield ($context["content_bottom"] ?? null);
        yield "
\t\t</div>
\t\t";
        // line 963
        yield "\t</div>
</div>
";
        // line 1018
        yield "
<script type=\"text/javascript\"><!--
   \$('#input-subscription').on('change', function(e) {
      var element = this;

      \$('.subscription').addClass('d-none');

      \$('#subscription-description-' + \$(element).val()).removeClass('d-none');
   });

   \$('#form-product').on('submit', function(e) {
      e.preventDefault();

      \$.ajax({
         url: 'index.php?route=checkout/cart.add&language=";
        // line 1032
        yield ($context["language"] ?? null);
        yield "',
         type: 'post',
         data: \$('#form-product').serialize(),
         dataType: 'json',
         contentType: 'application/x-www-form-urlencoded',
         cache: false,
         processData: false,
         beforeSend: function() {
               \$('#button-cart').button('loading');
         },
         complete: function() {
               \$('#button-cart').button('reset');
         },
         success: function(json) {
               console.log(json);

               \$('#form-product').find('.is-invalid').removeClass('is-invalid');
               \$('#form-product').find('.invalid-feedback').removeClass('d-block');

               if (json['error']) {
                  for (key in json['error']) {
                     \$('#input-' + key.replaceAll('_', '-')).addClass('is-invalid').find('.form-control, .form-select, .form-check-input, .form-check-label').addClass('is-invalid');
                     \$('#error-' + key.replaceAll('_', '-')).html(json['error'][key]).addClass('d-block');
                  }
               }

               if (json['success']) {
                  \$('#alert').prepend('<div class=\"alert alert-success alert-dismissible\"><i class=\"fa-solid fa-circle-check\"></i> ' + json['success'] + ' <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\"></button></div>');

                  \$('#cart').load('index.php?route=common/cart.info&language=";
        // line 1061
        yield ($context["language"] ?? null);
        yield "');
               }
         },
         error: function(xhr, ajaxOptions, thrownError) {
               console.log(thrownError + \"\\r\\n\" + xhr.statusText + \"\\r\\n\" + xhr.responseText);
         }
      });
   });

   var bbVariantCombosEl = document.getElementById('bb-variant-combos');
   var bbVariantCombos = bbVariantCombosEl ? JSON.parse(bbVariantCombosEl.textContent) : [];
   var \$bbVariantGroups = \$('.bb-variant-group');
   var bbVariantTotalGroups = \$bbVariantGroups.length;
   var bbVariantSelected = {};

   \$('.bb-variant-swatch.bb-active').each(function() {
      bbVariantSelected[\$(this).data('option-id')] = \$(this).data('value-id');
   });

   // Does at least one real variant combo match every key/value in \"test\"?
   function bbVariantReachable(test) {
      return bbVariantCombos.some(function(combo) {
         for (var key in test) {
            if (String(combo.variant[key]) !== String(test[key])) {
               return false;
            }
         }

         return true;
      });
   }

   // Cascade from \"skipIndex\" (-1 = no anchor, just validate) to every OTHER group,
   // auto-selecting the first available/compatible value in each when autoSelect is true.
   function bbCascade(skipIndex, autoSelect) {
      var cumulative = {};

      if (skipIndex !== -1) {
         var anchor_option_id = \$bbVariantGroups.eq(skipIndex).find('.bb-variant-swatch').first().data('option-id');

         if (bbVariantSelected[anchor_option_id] !== undefined) {
            cumulative[anchor_option_id] = bbVariantSelected[anchor_option_id];
         }
      }

      \$bbVariantGroups.each(function(idx) {
         if (idx === skipIndex) {
            return;
         }

         var \$group = \$(this);
         var option_id = \$group.find('.bb-variant-swatch').first().data('option-id');

         \$group.find('.bb-variant-swatch').each(function() {
            var test = \$.extend({}, cumulative);

            test[option_id] = \$(this).data('value-id');

            \$(this).toggle(bbVariantReachable(test));
         });

         var \$active = \$group.find('.bb-variant-swatch.bb-active');

         if (\$active.length && \$active.is(':hidden')) {
            \$active.removeClass('bb-active border-[#6c7fd8] bg-[#f7f8ff]').addClass('border-[#eee]');

            delete bbVariantSelected[option_id];

            \$active = \$();
         }

         if (!\$active.length && autoSelect) {
            var \$first = \$group.find('.bb-variant-swatch:visible').first();

            if (\$first.length) {
               \$group.find('.bb-variant-swatch').removeClass('bb-active border-[#6c7fd8] bg-[#f7f8ff]').addClass('border-[#eee]');
               \$first.removeClass('border-[#eee]').addClass('bb-active border-[#6c7fd8] bg-[#f7f8ff]');

               bbVariantSelected[option_id] = \$first.data('value-id');

               \$active = \$first;
            }
         }

         if (\$active.length) {
            cumulative[option_id] = bbVariantSelected[option_id];
         }
      });
   }

   // Exact-match combos (same option count, same values) for \"test\".
   function bbMatchingCombos(test) {
      var testKeys = Object.keys(test);

      return bbVariantCombos.filter(function(combo) {
         if (Object.keys(combo.variant).length !== testKeys.length) {
            return false;
         }

         for (var key in test) {
            if (String(combo.variant[key]) !== String(test[key])) {
               return false;
            }
         }

         return true;
      });
   }

   function bbUpdateLastGroupPrices() {
      if (!\$bbVariantGroups.length) {
         return;
      }

      var \$lastGroup = \$bbVariantGroups.last();
      var last_option_id = \$lastGroup.find('.bb-variant-swatch').first().data('option-id');

      var base = {};

      for (var key in bbVariantSelected) {
         if (String(key) !== String(last_option_id)) {
            base[key] = bbVariantSelected[key];
         }
      }

      \$lastGroup.find('.bb-variant-swatch').each(function() {
         var test = \$.extend({}, base);

         test[last_option_id] = \$(this).data('value-id');

         var matches = bbMatchingCombos(test);
         var \$priceEl = \$(this).find('.bb-variant-swatch-price');

         if (matches.length === 1 && matches[0].price_formatted) {
            \$priceEl.text(matches[0].price_formatted).show();
         } else {
            \$priceEl.text('').hide();
         }
      });
   }

   bbCascade(-1, false);
   bbUpdateLastGroupPrices();

   \$('.bb-variant-swatch').on('click', function() {
      var swatch = this;
      var \$group = \$(swatch).closest('.bb-variant-group');
      var index = \$bbVariantGroups.index(\$group);
      var option_id = \$(swatch).data('option-id');
      var value_id = \$(swatch).data('value-id');

      if (\$(swatch).hasClass('bb-active') || !\$(swatch).is(':visible')) {
         return;
      }

      bbVariantSelected[option_id] = value_id;

      \$group.find('.bb-variant-swatch').removeClass('bb-active border-[#6c7fd8] bg-[#f7f8ff]').addClass('border-[#eee]');
      \$(swatch).removeClass('border-[#eee]').addClass('bb-active border-[#6c7fd8] bg-[#f7f8ff]');

      bbCascade(index, true);
      bbUpdateLastGroupPrices();

      if (Object.keys(bbVariantSelected).length !== bbVariantTotalGroups) {
         return;
      }

      var matches = bbMatchingCombos(bbVariantSelected);

      if (matches.length && matches[0].href) {
         \$('.bb-loader').stop(true).css({ display: 'flex', opacity: 1 });
         \$('.bb-variant-swatch').css({ 'pointer-events': 'none', opacity: 0.5 });

         window.location.href = matches[0].href;
      }
   });

</script>
<script>
/* =========================================
   Custom Select
========================================= */

function initCustomSelect(\$this) {

    if (\$this.parent(\".select\").length) {
        return;
    }

    var selectOptions = \$this.children(\"option\").length;

    \$this.wrap('<div class=\"select\"></div>');

    \$this.after('<div class=\"custom-select\"></div>');

    var \$customSelect = \$this.next(\".custom-select\");

    \$customSelect.text(
        \$this.children(\"option:selected\").text()
    );

    var \$optionlist = \$(\"<ul />\", {
        class: \"select-options\"
    }).insertAfter(\$customSelect);

    for (var i = 0; i < selectOptions; i++) {

        \$(\"<li />\", {
            text: \$this.children(\"option\").eq(i).text(),
            rel: \$this.children(\"option\").eq(i).val()
        }).appendTo(\$optionlist);
    }

    \$customSelect.on(\"click\", function (e) {

        e.stopPropagation();

        if (\$this.prop(\"disabled\")) {
            return;
        }

        \$(\".custom-select\")
            .not(this)
            .removeClass(\"active\")
            .next(\".select-options\")
            .hide();

        \$(this)
            .toggleClass(\"active\")
            .next(\".select-options\")
            .slideToggle();
    });

    \$optionlist.on(\"click\", \"li\", function (e) {

        e.stopPropagation();

        if (\$this.prop(\"disabled\")) {
            return;
        }

        var val = \$(this).attr(\"rel\");

        \$customSelect
            .text(\$(this).text())
            .removeClass(\"active\");

        \$this.val(val).trigger(\"change\");

        \$optionlist.hide();
    });

    \$(document).on(\"click\", function () {

        \$customSelect.removeClass(\"active\");

        \$optionlist.hide();
    });
}


/* =========================================
   Rebuild Custom Select
========================================= */

function refreshCustomSelect(\$select) {

    var \$wrapper = \$select.parent(\".select\");

    if (!\$wrapper.length) {
        return;
    }

    var \$customSelect = \$wrapper.children(\".custom-select\");
    var \$optionlist = \$wrapper.children(\".select-options\");

    /* Remove old options */

    \$optionlist.empty();

    /* Add new options */

    \$select.children(\"option\").each(function () {

        \$(\"<li />\", {
            text: \$(this).text(),
            rel: \$(this).val()
        }).appendTo(\$optionlist);

    });

    /* Update selected text */

    \$customSelect.text(
        \$select.children(\"option:selected\").text()
    );
}


/* =========================================
   Initialize Selects
========================================= */

\$(\"select\").each(function () {

    initCustomSelect(\$(this));

});



/* =========================================
   District → Area
========================================= */

\$(document).on(\"change\", \"#distributor-district\", function () {

    var district = \$(this).val();

    var \$areaSelect = \$(\"#distributor-area\");
    var \$distributorSelect = \$(\"#distributor-list\");


    /* Reset Area */

    \$areaSelect
        .html(
            '<option value=\"\" selected disabled>Loading Area...</option>'
        )
        .prop(\"disabled\", true);

    refreshCustomSelect(\$areaSelect);


    /* Reset Distributor */

    \$distributorSelect
        .html(
            '<option value=\"\" selected disabled>Select Distributor</option>'
        )
        .prop(\"disabled\", true);

    refreshCustomSelect(\$distributorSelect);


    if (!district) {
        return;
    }


    \$.ajax({

        url: \"index.php?route=extension/blueberry/common/distributor.getAreas\",

        type: \"GET\",

        dataType: \"json\",

        data: {
            district: district
        },

        success: function (json) {

            console.log(\"Area Response:\", json);


            \$areaSelect.empty();

            \$areaSelect.append(
                '<option value=\"\" selected disabled>Select Your Area</option>'
            );


            if (json.areas && json.areas.length > 0) {

                \$.each(json.areas, function (index, area) {

                    \$areaSelect.append(
                        \$(\"<option>\", {
                            value: area.thana,
                            text: area.thana
                        })
                    );

                });

                \$areaSelect.prop(\"disabled\", false);

            } else {

                \$areaSelect
                    .html(
                        '<option value=\"\" selected disabled>No Area Found</option>'
                    )
                    .prop(\"disabled\", true);
            }


            /* IMPORTANT:
               Update custom dropdown */
            refreshCustomSelect(\$areaSelect);

        },


        error: function (xhr, status, error) {

            console.log(\"Area AJAX Error:\", error);
            console.log(\"Response:\", xhr.responseText);


            \$areaSelect
                .html(
                    '<option value=\"\" selected disabled>Unable to load Area</option>'
                )
                .prop(\"disabled\", true);

            refreshCustomSelect(\$areaSelect);
        }

    });

});



/* =========================================
   Area → Distributor
========================================= */

\$(document).on(\"change\", \"#distributor-area\", function () {

    var district = \$(\"#distributor-district\").val();

    var thana = \$(this).val();

    var \$distributorSelect = \$(\"#distributor-list\");


    \$distributorSelect
        .html(
            '<option value=\"\" selected disabled>Loading Distributor...</option>'
        )
        .prop(\"disabled\", true);

    refreshCustomSelect(\$distributorSelect);


    if (!district || !thana) {
        return;
    }


    \$.ajax({

        url: \"index.php?route=extension/blueberry/common/distributor.getDistributors\",

        type: \"GET\",

        dataType: \"json\",

        data: {
            district: district,
            thana: thana
        },

        success: function (json) {

\t\t\t\$distributorSelect.empty();

\t\t\tif (json.distributors && json.distributors.length > 0) {

\t\t\t\t\$distributorSelect.append(
\t\t\t\t\t'<option value=\"\" selected disabled>Select Distributor</option>'
\t\t\t\t);

\t\t\t\t\$.each(json.distributors, function (index, distributor) {

\t\t\t\t\tvar distributorText = distributor.name;

\t\t\t\t\t// if (distributor.address) {
\t\t\t\t\t// \tdistributorText += \" - \" + distributor.address;
\t\t\t\t\t// }

\t\t\t\t\t\$distributorSelect.append(
\t\t\t\t\t\t\$(\"<option>\", {
\t\t\t\t\t\t\tvalue: distributor.id,
\t\t\t\t\t\t\ttext: distributorText,
\t\t\t\t\t\t\t\"data-name\": distributor.name,
\t\t\t\t\t\t\t\"data-address\": distributor.address || \"\",
\t\t\t\t\t\t\t\"data-mobile\": distributor.mobile || \"\"
\t\t\t\t\t\t})
\t\t\t\t\t);

\t\t\t\t});

\t\t\t\t\$distributorSelect.prop(\"disabled\", false);

\t\t\t} else {

\t\t\t\t\$distributorSelect
\t\t\t\t\t.html(
\t\t\t\t\t\t'<option value=\"\" selected disabled>No Distributor Found</option>'
\t\t\t\t\t)
\t\t\t\t\t.prop(\"disabled\", true);
\t\t\t}

\t\t\trefreshCustomSelect(\$distributorSelect);
\t\t},


        error: function (xhr, status, error) {

            console.log(
                \"Distributor AJAX Error:\",
                error
            );

            console.log(
                \"Response:\",
                xhr.responseText
            );


            \$distributorSelect
                .html(
                    '<option value=\"\" selected disabled>Unable to load Distributor</option>'
                )
                .prop(\"disabled\", true);

            refreshCustomSelect(\$distributorSelect);
        }

    });

});
\$(document).on(\"change\", \"#distributor-list\", function () {

    var \$selected = \$(this).find(\"option:selected\");

    var name = \$selected.attr(\"data-name\") || \"\";
    var address = \$selected.attr(\"data-address\") || \"\";
    var mobile = \$selected.attr(\"data-mobile\") || \"\";

    if (!name) {
        \$(\"#distributor-details\").addClass(\"hidden\");
        return;
    }

    \$(\"#distributor-name\").text(name);

    \$(\"#distributor-address\").text(
        address || \"N/A\"
    );

    \$(\"#distributor-mobile\")
        .text(mobile || \"N/A\")
        .attr(
            \"href\",
            mobile ? \"tel:\" + mobile : \"#\"
        );

    \$(\"#distributor-details\").removeClass(\"hidden\");
});
</script>
";
        // line 1627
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
        return "extension/blueberry/catalog/view/template/product/product.twig";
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
        return array (  1855 => 1627,  1286 => 1061,  1254 => 1032,  1238 => 1018,  1234 => 963,  1228 => 960,  1005 => 738,  1002 => 737,  990 => 734,  985 => 733,  983 => 732,  980 => 731,  971 => 728,  969 => 727,  961 => 721,  954 => 716,  946 => 713,  936 => 709,  930 => 706,  926 => 704,  922 => 703,  913 => 697,  906 => 692,  902 => 691,  895 => 686,  893 => 685,  878 => 673,  840 => 637,  832 => 632,  827 => 629,  825 => 628,  817 => 623,  764 => 573,  759 => 570,  709 => 389,  699 => 385,  693 => 382,  689 => 380,  685 => 379,  599 => 295,  590 => 287,  585 => 283,  576 => 280,  571 => 279,  567 => 278,  560 => 273,  536 => 250,  519 => 235,  517 => 234,  476 => 200,  444 => 170,  439 => 168,  436 => 167,  428 => 164,  417 => 160,  409 => 158,  407 => 157,  399 => 156,  395 => 155,  391 => 154,  388 => 153,  384 => 152,  379 => 150,  376 => 149,  372 => 148,  369 => 147,  367 => 146,  363 => 144,  358 => 141,  353 => 138,  349 => 136,  347 => 135,  343 => 134,  340 => 133,  335 => 130,  331 => 128,  329 => 127,  325 => 126,  322 => 125,  320 => 124,  316 => 122,  314 => 121,  311 => 120,  308 => 119,  296 => 113,  290 => 110,  282 => 104,  277 => 103,  275 => 102,  269 => 99,  262 => 94,  258 => 92,  248 => 88,  244 => 87,  240 => 86,  236 => 84,  231 => 83,  224 => 79,  220 => 78,  216 => 77,  212 => 75,  210 => 74,  206 => 72,  196 => 68,  192 => 67,  188 => 66,  184 => 64,  179 => 63,  172 => 59,  168 => 58,  164 => 57,  160 => 55,  158 => 54,  154 => 52,  152 => 51,  140 => 42,  137 => 41,  127 => 32,  112 => 30,  106 => 27,  100 => 25,  94 => 22,  91 => 21,  89 => 20,  86 => 19,  80 => 15,  77 => 14,  60 => 13,  56 => 12,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{{ header }}
<div id=\"product-info\" class=\"max-w-[1320px] mx-auto px-0 lg:px-4\">
\t<!-- Breadcrumb -->
\t<section class=\"section-breadcrumb mb-[20px] max-[1199px]:mb-[15px] border-b border-solid border-[#eee] bg-[#f8f8fb]\">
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
\t<div class=\"w-full\">
\t\t{# {{ column_left }} #}
\t\t<div id=\"content1\" class=\"w-full\">
\t\t\t{{ content_top }}
\t\t\t<section class=\"section-product py-[10px]\">
\t\t\t\t<div class=\"flex flex-wrap justify-between relative items-center mx-auto min-[1400px]:max-w-[1320px] min-[1200px]:max-w-[1140px] min-[992px]:max-w-[960px] min-[768px]:max-w-[720px] min-[576px]:max-w-[540px]\">
\t\t\t\t\t<div class=\"flex flex-wrap w-full\">
\t\t\t\t\t\t<div class=\"w-full px-[12px] mb-3\">
\t\t\t\t\t\t\t<div class=\"bb-single-pro mb-[10px]\">
\t\t\t\t\t\t\t\t<div class=\"flex flex-wrap mx-[-12px]\">
\t\t\t\t\t\t\t\t\t<div class=\"min-[992px]:w-[41.66%] h-full w-full px-[12px] mb-[10px]\">
\t\t\t\t\t\t\t\t\t\t<div class=\"single-pro-slider h-full sticky top-[0] p-[15px] border-[1px] border-solid border-[#eee] rounded-[24px] max-[991px]:max-w-[500px] max-[991px]:m-auto\">
\t\t\t\t\t\t\t\t\t\t\t{% if thumb or images %}
\t\t\t\t\t\t\t\t\t\t\t\t<!-- Main Images -->
\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"single-product-cover\">
\t\t\t\t\t\t\t\t\t\t\t\t\t{% if thumb %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"single-slide zoom-image-hover rounded-tl-[15px] rounded-tr-[15px]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<img
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tsrc=\"{{ thumb }}\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\ttitle=\"{{ heading_title }}\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\talt=\"{{ heading_title }}\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tclass=\"w-full rounded-tl-[15px] rounded-tr-[15px]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t{% endif %}
\t\t\t\t\t\t\t\t\t\t\t\t\t{% for image in images %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"single-slide zoom-image-hover rounded-tl-[15px] rounded-tr-[15px]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<img
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tsrc=\"{{ image.thumb }}\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\ttitle=\"{{ heading_title }}\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\talt=\"{{ heading_title }}\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tclass=\"w-full rounded-tl-[15px] rounded-tr-[15px]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t{% endfor %}
\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"single-nav-thumb w-full overflow-hidden\">
\t\t\t\t\t\t\t\t\t\t\t\t\t{% if thumb %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"single-slide px-[10px] block\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<img
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tsrc=\"{{ thumb }}\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\ttitle=\"{{ heading_title }}\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\talt=\"{{ heading_title }}\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tclass=\"w-full border border-solid border-transparent transition-all duration-300 cursor-pointer rounded-[15px]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t{% endif %}
\t\t\t\t\t\t\t\t\t\t\t\t\t{% for image in images %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"single-slide px-[10px] block\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<img
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tsrc=\"{{ image.thumb }}\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\ttitle=\"{{ heading_title }}\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\talt=\"{{ heading_title }}\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tclass=\"w-full border border-solid border-transparent transition-all duration-300 cursor-pointer rounded-[15px]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t{% endfor %}
\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t{% endif %}
\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t<div class=\"min-[992px]:w-[33.33%] w-full px-[12px] mb-[24px]\">
\t\t\t\t\t\t\t\t\t\t<div class=\"bb-single-pro-contact\">
\t\t\t\t\t\t\t\t\t\t\t<div class=\"bb-sub-title mb-[10px]\">
\t\t\t\t\t\t\t\t\t\t\t\t<h4 class=\"font-quicksand text-[22px] tracking-[0.03rem] font-bold leading-[1.2] text-[#3d4750]\">{{ model }}</h4>
\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t<ul class=\"space-y-2\">
\t\t\t\t\t\t\t\t\t\t\t\t{% if short_description_attribute %}
\t\t\t\t\t\t\t\t\t\t\t\t\t{% for attribute in short_description_attribute %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<li class=\"flex items-center gap-3 rounded-lg border border-gray-100 bg-gray-50 px-4 py-3 transition-all duration-200 hover:border-[#6c7fd8] hover:bg-[#f7f8ff]\">

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"mt-1 h-3 w-3 rounded-full bg-[#6c7fd8] shrink-0\"></span>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"text-[15px] leading-6\">
\t\t\t                                                   <span class=\"text-[#3d4750]\">
\t\t\t                                                      {{ attribute.name }}
\t\t\t                                                   </span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"text-[#686e7d]\">
\t\t\t                                                      : {{ attribute.text|nl2br }}
\t\t\t                                                   </span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t\t\t\t\t{% endfor %}
\t\t\t\t\t\t\t\t\t\t\t\t{% endif %}
\t\t\t\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t\t\t\t\t{% if price %}
\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"bb-single-price-wrap flex justify-between py-[10px]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"bb-single-price py-[15px]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% if not special %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"price mb-[8px]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<h5 class=\"font-quicksand leading-[1.2] tracking-[0.03rem] text-[20px] font-extrabold text-[#3d4750]\">{{ price }} 
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% if tax_class_id %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span>+ VAT</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% endif %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</h5>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% else %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"mrp\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<p class=\"font-Poppins text-[16px] font-light text-[#686e7d] leading-[28px] tracking-[0.03rem]\">M.S.R.P. : <span class=\"text-[15px] line-through\">{{ special }}</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% if tax_class_id %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span>+ VAT</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% endif %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</p>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% endif %}
\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t{% endif %}


\t\t\t\t\t\t\t\t\t\t\t {% if variant_groups %}
                                 <div id=\"bb-variant-groups\" class=\"mb-[15px]\">
                                    {% for group in variant_groups %}
                                    <div class=\"bb-variant-group mb-[12px]\">
                                       <label class=\"form-label font-semibold text-[#3d4750] block mb-[8px]\">{{ group.name }}</label>
                                       <div class=\"flex flex-wrap gap-2\">
                                          {% for value in group.value %}
                                          <button type=\"button\"
                                             data-option-id=\"{{ group.product_option_id }}\"
                                             data-value-id=\"{{ value.product_option_value_id }}\"
                                             class=\"bb-variant-swatch{% if value.active %} bb-active border-[#6c7fd8] bg-[#f7f8ff]{% else %} border-[#eee]{% endif %} flex items-center gap-2 px-3 py-2 rounded-lg border text-[13px] text-[#3d4750] hover:border-[#6c7fd8] transition-all duration-200\">
                                             {% if value.image %}
                                             <img src=\"{{ value.image }}\" alt=\"{{ value.name }}\" class=\"w-[24px] h-[24px] object-contain rounded\">
                                             {% endif %}
                                             <span>{{ value.name }}</span>
                                             <span class=\"bb-variant-swatch-price text-[11px] text-[#6c7fd8] font-semibold\" style=\"display:none;\"></span>
                                          </button>
                                          {% endfor %}
                                       </div>
                                    </div>
                                    {% endfor %}
                                 </div>
                                 <script type=\"application/json\" id=\"bb-variant-combos\">{{ variant_combos|json_encode|raw }}</script>
                                 {% endif %}



\t\t\t\t\t\t\t\t\t\t\t<div class=\"mt-6\">
\t\t\t\t\t\t\t\t\t\t\t\t<button type=\"button\"
\t\t\t\t\t\t\t\t\t\t\t\t\tid=\"buyFromBtn\"
\t\t\t\t\t\t\t\t\t\t\t\t\tclass=\"flex w-full items-center justify-center gap-2 rounded-xl border-2 border-[#6c7fd8] py-3 font-semibold text-[#6c7fd8] transition-all duration-300 hover:bg-[#6c7fd8] hover:text-white\">

\t\t\t\t\t\t\t\t\t\t\t\t\t<svg xmlns=\"http://www.w3.org/2000/svg\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\tclass=\"h-5 w-5\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\tfill=\"none\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\tviewBox=\"0 0 24 24\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\tstroke=\"currentColor\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<path stroke-linecap=\"round\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tstroke-linejoin=\"round\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tstroke-width=\"2\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\td=\"M9 17H6a2 2 0 01-2-2V7a2 2 0 012-2h8a2 2 0 012 2v2h2.586a1 1 0 01.707.293l2.414 2.414A1 1 0 0122 12.414V15a2 2 0 01-2 2h-1M9 17a2 2 0 104 0m-4 0a2 2 0 104 0m5 0a2 2 0 104 0\"/>
\t\t\t\t\t\t\t\t\t\t\t\t\t</svg>

\t\t\t\t\t\t\t\t\t\t\t\t\tBuy From
\t\t\t\t\t\t\t\t\t\t\t\t</button>
\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t<div id=\"buyPopup\"
\t\t\t\t\t\t\t\t\t\t\t\tclass=\"fixed inset-0 z-[9999] hidden items-center justify-center bg-black/50 p-4\">

\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"relative w-full max-w-4xl rounded-2xl bg-white p-6 shadow-2xl\">
\t\t\t\t\t\t\t\t\t\t\t\t\t<button id=\"closePopup\" type=\"button\" class=\"bb-close-modal transition-all duration-[0.3s] ease-in-out w-[16px] h-[20px] absolute top-[-5px] right-[27px] bg-[#e04e4eb3] rounded-[10px] cursor-pointer hover:bg-[#e04e4e]\" title=\"Close\"></button>

\t\t\t\t\t\t\t\t\t\t\t\t\t<!-- OPTIONS -->
\t\t\t\t\t\t\t\t\t\t\t\t\t<div id=\"buyOptions\" class=\"grid grid-cols-1 gap-3 {% if b2b_contacts %}sm:grid-cols-3{% else %}sm:grid-cols-2{% endif %}\">

\t\t\t\t\t\t\t\t\t\t\t\t\t\t<button id=\"plazaBtn\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tclass=\"rounded-xl border p-4 text-left transition hover:border-[#6c7fd8] hover:bg-[#f5f7ff]\">

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"mb-2 text-lg\">🛒</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"font-semibold text-gray-800\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tBuy From Plaza
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"mt-1 text-xs text-gray-500\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tPurchase online
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t</button>


\t\t\t\t\t\t\t\t\t\t\t\t\t\t<button id=\"distributorBtn\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tclass=\"rounded-xl border p-4 text-left transition hover:border-green-500 hover:bg-green-50\">

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"mb-2 text-lg\">🚚</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"font-semibold text-gray-800\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tBuy From Distributor
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"mt-1 text-xs text-gray-500\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tFind distributor
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t</button>


\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% if b2b_contacts %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<button id=\"b2bBtn\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tclass=\"rounded-xl border p-4 text-left transition hover:border-purple-500 hover:bg-purple-50\">

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"mb-2 text-lg\">🏢</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"font-semibold text-gray-800\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tB2B
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"mt-1 text-xs text-gray-500\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tBusiness purchase
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t</button>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% endif %}

\t\t\t\t\t\t\t\t\t\t\t\t\t</div>


\t\t\t\t\t\t\t\t\t\t\t\t\t<!-- DISTRIBUTOR -->
\t\t\t\t\t\t\t\t\t\t\t\t\t<div id=\"distributorForm\" class=\"hidden\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"flex justify-between\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t  <div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<h4 class=\"mb-4 font-bold text-gray-800\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tFind Distributor
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</h4>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t  </div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<button
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\ttype=\"button\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tclass=\"backBtn mb-4 inline-flex items-center gap-2 rounded-lg border border-[#6c7fd8] bg-white px-4 py-2 text-sm font-semibold text-[#6c7fd8] transition-all duration-300 hover:bg-[#6c7fd8] hover:text-white\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<i class=\"ri-arrow-left-line\"></i>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tBack
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</button>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"grid grid-cols-1 gap-3 md:grid-cols-3\">

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{# District #}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"bb-select-inner\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"custom-select py-3 px-2 text-sm text-[#777] relative rounded-xl border focus:border-[#6c7fd8]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<select id=\"distributor-district\" name=\"distributor_district\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<option value=\"\" selected disabled>Select Your District</option>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% for district in districts %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<option value=\"{{ district.district }}\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{{ district.district }}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</option>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% endfor %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</select>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{# Area / Thana #}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"bb-select-inner\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"custom-select py-3 px-2 text-sm text-[#777] relative rounded-xl border focus:border-[#6c7fd8]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<select id=\"distributor-area\" disabled>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<option value=\"\" selected disabled>Select Your Area</option>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</select>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{# Distributor #}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"bb-select-inner\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"custom-select py-3 px-2 text-sm text-[#777] relative rounded-xl border focus:border-[#6c7fd8]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<select id=\"distributor-list\" disabled>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<option value=\"\" selected disabled>Select Distributor</option>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</select>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div  id=\"distributor-details\" class=\"mt-4 rounded-xl border border-[#e6e9f2] bg-[#f8f9ff] p-4 hidden\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"mb-3 flex items-center gap-2\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"flex h-9 w-9 items-center justify-center rounded-lg bg-[#6c7fd8]/10 text-[#6c7fd8]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<svg xmlns=\"http://www.w3.org/2000/svg\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tclass=\"h-5 w-5\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tfill=\"none\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tviewBox=\"0 0 24 24\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tstroke=\"currentColor\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<path stroke-linecap=\"round\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tstroke-linejoin=\"round\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tstroke-width=\"2\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\td=\"M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0H5m14 0h2m-2 0h-2M9 7h1m-1 4h1m4-4h1m-1 4h1M9 21v-4h6v4\"/>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</svg>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<h4 class=\"font-bold text-gray-800\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tDistributor Information
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</h4>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"space-y-2 text-sm\">

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"font-semibold text-gray-600\">Name :</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span id=\"distributor-name\" class=\"font-bold text-gray-800\"></span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"font-semibold text-gray-600\">Address :</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span id=\"distributor-address\" class=\"text-gray-700\"></span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"font-semibold text-gray-600\">Mobile :</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<a id=\"distributor-mobile\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\thref=\"#\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tclass=\"font-semibold text-[#6c7fd8] hover:underline\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"mt-4 border-t border-[#e1e4ee] pt-3 text-xs leading-5 text-gray-600\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tপণ্য ক্রয়ের জন্য ডিস্ট্রিবিউটরের সাথে সরাসরি ফোনে যোগাযোগ করতে পারেন
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tঅথবা তথ্য এবং পরামর্শের জন্য কল করুন
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<a href=\"tel:08000016267\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tclass=\"font-bold text-[#6c7fd8]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t০৮০০০০১৬২৬৭
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t(টোল ফ্রী) অথবা
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<a href=\"tel:16267\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tclass=\"font-bold text-[#6c7fd8]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t১৬২৬৭
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tনম্বরে।
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t</div>


\t\t\t\t\t\t\t\t\t\t\t\t\t
\t\t\t\t\t\t\t\t\t\t\t\t\t<!-- B2B -->
\t\t\t\t\t\t\t\t\t\t\t\t\t<div id=\"b2bForm\" class=\"hidden\">
\t\t\t\t\t\t\t\t\t\t\t\t\t <div class=\"flex justify-between\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<h4 class=\"mb-4 font-bold text-gray-800\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tB2B Contact
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</h4>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<button
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\ttype=\"button\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tclass=\"backBtn mb-4 inline-flex items-center gap-2 rounded-lg border border-[#6c7fd8] bg-white px-4 py-2  text-sm font-semibold text-[#6c7fd8] transition-all duration-300 hover:bg-[#6c7fd8] hover:text-white\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<i class=\"ri-arrow-left-line\"></i>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tBack
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</button>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<!-- B2B Information -->
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"max-h-[400px] overflow-y-auto rounded-2xl border border-gray-200 bg-gray-50 p-5\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"grid grid-cols-1 md:grid-cols-2 gap-5 text-sm text-gray-700\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% for b2b_contact in b2b_contacts %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"rounded-xl bg-white p-4 shadow-sm\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<h6 class=\"mb-3 font-bold uppercase text-[#6c7fd8]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{{ b2b_contact.label }}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</h6>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"space-y-2 break-words leading-6 [*&*_a]:break-all [*&*_a]:text-[#6c7fd8] [*&*_a:hover]:underline [*&*_b]:text-gray-900 [*&*_strong]:text-gray-900\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{{ b2b_contact.contact_details }}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% endfor %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t</div>



\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t<script>
\t\t\t\t\t\t\t\t\t\t\t\$(function () {

\t\t\t\t\t\t\t\t\t\t\t\t\$('#buyFromBtn').click(function () {
\t\t\t\t\t\t\t\t\t\t\t\t\t\$('#buyPopup').removeClass('hidden').addClass('flex');
\t\t\t\t\t\t\t\t\t\t\t\t});

\t\t\t\t\t\t\t\t\t\t\t\t\$('#closePopup').click(function () {
\t\t\t\t\t\t\t\t\t\t\t\t\t\$('#buyPopup').addClass('hidden').removeClass('flex');
\t\t\t\t\t\t\t\t\t\t\t\t});

\t\t\t\t\t\t\t\t\t\t\t\t\$('#buyPopup').click(function (e) {
\t\t\t\t\t\t\t\t\t\t\t\t\tif (e.target === this) {
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\$('#buyPopup').addClass('hidden').removeClass('flex');
\t\t\t\t\t\t\t\t\t\t\t\t\t}
\t\t\t\t\t\t\t\t\t\t\t\t});

\t\t\t\t\t\t\t\t\t\t\t\t\$('#plazaBtn').click(function () {
\t\t\t\t\t\t\t\t\t\t\t\t\twindow.open('https://waltonplaza.com.bd', '_blank');
\t\t\t\t\t\t\t\t\t\t\t\t});

\t\t\t\t\t\t\t\t\t\t\t\t\$('#distributorBtn').click(function () {
\t\t\t\t\t\t\t\t\t\t\t\t\t\$('#buyOptions').addClass('hidden');
\t\t\t\t\t\t\t\t\t\t\t\t\t\$('#distributorForm').removeClass('hidden');
\t\t\t\t\t\t\t\t\t\t\t\t});

\t\t\t\t\t\t\t\t\t\t\t\t\$('#b2bBtn').click(function () {
\t\t\t\t\t\t\t\t\t\t\t\t\t\$('#buyOptions').addClass('hidden');
\t\t\t\t\t\t\t\t\t\t\t\t\t\$('#b2bForm').removeClass('hidden');
\t\t\t\t\t\t\t\t\t\t\t\t});

\t\t\t\t\t\t\t\t\t\t\t\t\$('.backBtn').click(function () {
\t\t\t\t\t\t\t\t\t\t\t\t\t\$('#distributorForm, #b2bForm').addClass('hidden');
\t\t\t\t\t\t\t\t\t\t\t\t\t\$('#buyOptions').removeClass('hidden');
\t\t\t\t\t\t\t\t\t\t\t\t});

\t\t\t\t\t\t\t\t\t\t\t});
\t\t\t\t\t\t\t\t\t\t\t</script>

\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t{# <div class=\"product-attribute-info my-[20px]\">
\t\t\t\t\t\t\t\t\t\t\t<div id=\"product\">
\t\t\t\t\t\t\t\t\t\t\t\t<form id=\"form-product\">
\t\t\t\t\t\t\t\t\t\t\t\t\t{% if options %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<hr>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<h3>{{ text_option }}</h3>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% for option in options %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% if option.type == 'select' %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"mb-3{% if option.required %} required{% endif %}\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<label for=\"input-option-{{ option.product_option_id }}\" class=\"form-label\">{{ option.name }}</label>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<select name=\"option[{{ option.product_option_id }}]\" id=\"input-option-{{ option.product_option_id }}\" class=\"form-select\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<option value=\"\">{{ text_select }}</option>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% for option_value in option.product_option_value %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<option value=\"{{ option_value.product_option_value_id }}\">{{ option_value.name }}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% if option_value.price %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t({{ option_value.price_prefix }}{{ option_value.price }})
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% endif %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</option>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% endfor %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</select>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div id=\"error-option-{{ option.product_option_id }}\" class=\"invalid-feedback\"></div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% endif %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% if option.type == 'radio' %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"mb-3{% if option.required %} required{% endif %}\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<label class=\"form-label\">{{ option.name }}</label>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div id=\"input-option-{{ option.product_option_id }}\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% for option_value in option.product_option_value %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"form-check\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<input type=\"radio\" name=\"option[{{ option.product_option_id }}]\" value=\"{{ option_value.product_option_value_id }}\" id=\"input-option-value-{{ option_value.product_option_value_id }}\" class=\"form-check-input\"/>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<label for=\"input-option-value-{{ option_value.product_option_value_id }}\" class=\"form-check-label\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% if option_value.image %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<img src=\"{{ option_value.image }}\" alt=\"{{ option_value.name }} {% if option_value.price %}{{ option_value.price_prefix }} {{ option_value.price }}{% endif %}\" class=\"img-thumbnail\"/>{% endif %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{{ option_value.name }}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% if option_value.price %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t({{ option_value.price_prefix }}{{ option_value.price }})
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% endif %}</label>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% endfor %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div id=\"error-option-{{ option.product_option_id }}\" class=\"invalid-feedback\"></div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% endif %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% if option.type == 'checkbox' %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"mb-3{% if option.required %} required{% endif %}\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<label class=\"form-label\">{{ option.name }}</label>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div id=\"input-option-{{ option.product_option_id }}\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% for option_value in option.product_option_value %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"form-check\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<input type=\"checkbox\" name=\"option[{{ option.product_option_id }}][]\" value=\"{{ option_value.product_option_value_id }}\" id=\"input-option-value-{{ option_value.product_option_value_id }}\" class=\"form-check-input\"/>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<label for=\"input-option-value-{{ option_value.product_option_value_id }}\" class=\"form-check-label\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% if option_value.image %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<img src=\"{{ option_value.image }}\" alt=\"{{ option_value.name }} {% if option_value.price %}{{ option_value.price_prefix }} {{ option_value.price }}{% endif %}\" class=\"img-thumbnail\"/>{% endif %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{{ option_value.name }}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% if option_value.price %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t({{ option_value.price_prefix }}{{ option_value.price }})
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% endif %}</label>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% endfor %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div id=\"error-option-{{ option.product_option_id }}\" class=\"invalid-feedback\"></div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% endif %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% if option.type == 'text' %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"mb-3{% if option.required %} required{% endif %}\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<label for=\"input-option-{{ option.product_option_id }}\" class=\"form-label\">{{ option.name }}</label>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<input type=\"text\" name=\"option[{{ option.product_option_id }}]\" value=\"{{ option.value }}\" placeholder=\"{{ option.name }}\" id=\"input-option-{{ option.product_option_id }}\" class=\"form-control\"/>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div id=\"error-option-{{ option.product_option_id }}\" class=\"invalid-feedback\"></div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% endif %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% if option.type == 'textarea' %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"mb-3{% if option.required %} required{% endif %}\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<label for=\"input-option-{{ option.product_option_id }}\" class=\"form-label\">{{ option.name }}</label>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<textarea name=\"option[{{ option.product_option_id }}]\" rows=\"5\" placeholder=\"{{ option.name }}\" id=\"input-option-{{ option.product_option_id }}\" class=\"form-control\">{{ option.value }}</textarea>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div id=\"error-option-{{ option.product_option_id }}\" class=\"invalid-feedback\"></div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% endif %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% if option.type == 'file' %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"mb-3{% if option.required %} required{% endif %}\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<label for=\"button-upload-{{ option.product_option_id }}\" class=\"form-label\">{{ option.name }}</label>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<button type=\"button\" id=\"button-upload-{{ option.product_option_id }}\" data-oc-toggle=\"upload\" data-oc-url=\"{{ upload }}\" data-oc-target=\"#input-option-{{ option.product_option_id }}\" data-oc-size-max=\"{{ config_file_max_size }}\" data-oc-size-error=\"{{ error_upload_size }}\" class=\"btn btn-light btn-block\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<i class=\"fa-solid fa-upload\"></i> {{ button_upload }}</button>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<input type=\"hidden\" name=\"option[{{ option.product_option_id }}]\" value=\"\" id=\"input-option-{{ option.product_option_id }}\"/>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div id=\"error-option-{{ option.product_option_id }}\" class=\"invalid-feedback\"></div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% endif %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% if option.type == 'date' %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"mb-3{% if option.required %} required{% endif %}\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<label for=\"input-option-{{ option.product_option_id }}\" class=\"form-label\">{{ option.name }}</label>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<input type=\"date\" name=\"option[{{ option.product_option_id }}]\" value=\"{{ option.value }}\" id=\"input-option-{{ option.product_option_id }}\" class=\"form-control\"/>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div id=\"error-option-{{ option.product_option_id }}\" class=\"invalid-feedback\"></div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% endif %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% if option.type == 'time' %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"mb-3{% if option.required %} required{% endif %}\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<label for=\"input-option-{{ option.product_option_id }}\" class=\"form-label\">{{ option.name }}</label>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<input type=\"time\" name=\"option[{{ option.product_option_id }}]\" value=\"{{ option.value }}\" id=\"input-option-{{ option.product_option_id }}\" class=\"form-control\"/>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div id=\"error-option-{{ option.product_option_id }}\" class=\"invalid-feedback\"></div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% endif %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% if option.type == 'datetime' %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"mb-3{% if option.required %} required{% endif %}\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<label for=\"input-option-{{ option.product_option_id }}\" class=\"form-label\">{{ option.name }}</label>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<input type=\"datetime-local\" name=\"option[{{ option.product_option_id }}]\" value=\"{{ option.value }}\" id=\"input-option-{{ option.product_option_id }}\" class=\"form-control\"/>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div id=\"error-option-{{ option.product_option_id }}\" class=\"invalid-feedback\"></div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% endif %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% endfor %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t{% endif %}
\t\t\t\t\t\t\t\t\t\t\t\t\t{% if subscription_plans %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<hr/>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<h3>{{ text_subscription }}</h3>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"mb-3 required\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<select name=\"subscription_plan_id\" id=\"input-subscription\" class=\"form-select\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<option value=\"\">{{ text_select }}</option>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% for subscription_plan in subscription_plans %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<option value=\"{{ subscription_plan.subscription_plan_id }}\">{{ subscription_plan.name }}</option>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% endfor %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</select>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% for subscription_plan in subscription_plans %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div id=\"subscription-description-{{ subscription_plan.subscription_plan_id }}\" class=\"form-text subscription d-none\">{{ subscription_plan.description }}</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% endfor %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div id=\"error-subscription\" class=\"invalid-feedback\"></div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t{% endif %}

\t\t\t\t\t\t\t\t\t\t\t\t</form>
\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t</div> #}
\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t<div class=\"min-[992px]:w-[25%] w-full px-[12px] mb-[24px]\">
\t\t\t\t\t\t\t\t\t\t<div class=\"w-full\">
\t\t\t\t\t\t\t\t\t\t\t{{ related }}
\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t<div class=\"w-full max-w-[520px] rounded-2xl border border-gray-200 bg-white p-2 shadow-sm\">
\t\t\t\t\t\t\t\t\t\t\t<div class=\"flex items-center justify-between gap-2\">
\t\t\t\t\t\t\t\t\t\t\t\t<div>
\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"flex items-center gap-2\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"shrink-0\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<img src=\"extension/blueberry/catalog/view/img/bsti.png\" alt=\"BSTI Logo\" class=\"w-16 h-16 object-contain\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<!-- Text -->
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<h3 class=\"text-[12px] font-bold text-[#1d4ed8]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tBSTI Verified
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</h3>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"flex items-center gap-2\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"flex h-6 w-6 items-center justify-center rounded-full bg-[#1d4ed8] text-white text-xs\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t✓
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"font-semibold text-gray-800 text-sm\">100%</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"text-xs text-gray-500\">Authentic</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t<p class=\"text-[10px] text-center text-gray-500\">
\t\t\t\t\t\t\t\t\t\t\t\t\tScan the QR code
\t\t\t\t\t\t\t\t\t\t\t\t\tto verify authenticity
\t\t\t\t\t\t\t\t\t\t\t\t</p>
\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t<!-- QR Code -->
\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"shrink-0 rounded-2xl border border-gray-200 bg-white\">
\t\t\t\t\t\t\t\t\t\t\t\t\t<img src=\"extension/blueberry/catalog/view/img/sample-qr.png\" alt=\"BSTI QR\" class=\"w-[100px] h-[100px] object-contain\">
\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>


\t\t\t\t\t\t\t<div class=\"bb-single-pro-tab\">

\t\t\t\t\t\t\t\t<!-- Tabs Navigation -->
\t\t\t\t\t\t\t\t<div id=\"productTabSection\" class=\"w-full\">
\t\t\t\t\t\t\t\t\t<div class=\"flex flex-wrap border-b border-gray-200\">

\t\t\t\t\t\t\t\t\t\t<!-- Description -->
\t\t\t\t\t\t\t\t\t\t<button data-tab=\"description\"
\t\t\t\t\t\t\t\t\t\t        class=\"tab-btn relative px-5 py-3 text-[16px] font-medium text-[#6c7fd8] active-tab\">
\t\t\t\t\t\t\t\t\t\t\t{{ tab_description }}
\t\t\t\t\t\t\t\t\t\t\t<span class=\"tab-line\"></span>
\t\t\t\t\t\t\t\t\t\t\t<span class=\"tab-arrow\"></span>
\t\t\t\t\t\t\t\t\t\t</button>

\t\t\t\t\t\t\t\t\t\t{% if attribute_groups %}
\t\t\t\t\t\t\t\t\t\t\t<!-- Specification -->
\t\t\t\t\t\t\t\t\t\t\t<button data-tab=\"specification\"
\t\t\t\t\t\t\t\t\t\t\t        class=\"tab-btn relative px-5 py-3 text-[16px] font-medium text-[#686e7d]\">
\t\t\t\t\t\t\t\t\t\t\t\t{{ tab_attribute }}
\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"tab-line\"></span>
\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"tab-arrow\"></span>
\t\t\t\t\t\t\t\t\t\t\t</button>
\t\t\t\t\t\t\t\t\t\t{% endif %}

\t\t\t\t\t\t\t\t\t\t<!-- Gallery -->
\t\t\t\t\t\t\t\t\t\t<button data-tab=\"gallery\" class=\"tab-btn relative px-5 py-3 text-[16px] font-medium text-[#686e7d]\">
\t\t\t\t\t\t\t\t\t\t\tPicture Gallery
\t\t\t\t\t\t\t\t\t\t\t<span class=\"tab-line\"></span>
\t\t\t\t\t\t\t\t\t\t\t<span class=\"tab-arrow\"></span>
\t\t\t\t\t\t\t\t\t\t</button>
\t\t\t\t\t\t\t\t\t\t<!-- Video Gallery -->
\t\t\t\t\t\t\t\t\t\t<button data-tab=\"videos\" class=\"tab-btn relative px-5 py-3 text-[16px] font-medium text-[#686e7d]\">
\t\t\t\t\t\t\t\t\t\t\tVideo Gallery
\t\t\t\t\t\t\t\t\t\t\t<span class=\"tab-line\"></span>
\t\t\t\t\t\t\t\t\t\t\t<span class=\"tab-arrow\"></span>
\t\t\t\t\t\t\t\t\t\t</button>
\t\t\t\t\t\t\t\t\t\t<!-- Supports -->
\t\t\t\t\t\t\t\t\t\t<button data-tab=\"supports\" class=\"tab-btn relative px-5 py-3 text-[16px] font-medium text-[#686e7d]\">
\t\t\t\t\t\t\t\t\t\t\tSupport
\t\t\t\t\t\t\t\t\t\t\t<span class=\"tab-line\"></span>
\t\t\t\t\t\t\t\t\t\t\t<span class=\"tab-arrow\"></span>
\t\t\t\t\t\t\t\t\t\t</button>
\t\t\t\t\t\t\t\t\t\t<!-- Download -->
\t\t\t\t\t\t\t\t\t\t<button data-tab=\"download\" class=\"tab-btn relative px-5 py-3 text-[16px] font-medium text-[#686e7d]\">
\t\t\t\t\t\t\t\t\t\t\tDownload
\t\t\t\t\t\t\t\t\t\t\t<span class=\"tab-line\"></span>
\t\t\t\t\t\t\t\t\t\t\t<span class=\"tab-arrow\"></span>
\t\t\t\t\t\t\t\t\t\t</button>

\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t<!-- Tab Contents -->
\t\t\t\t\t\t\t\t\t<div class=\"pt-6\">

\t\t\t\t\t\t\t\t\t\t<!-- Description -->
\t\t\t\t\t\t\t\t\t\t<div id=\"description\" class=\"tab-content block\">
\t\t\t\t\t\t\t\t\t\t\t<div class=\"bb-inner-tabs border border-[#eee] p-[8px] lg:p-[20px] rounded-[20px]\">
\t\t\t\t\t\t\t\t\t\t\t\t<div style=\"position:relative;\">
\t\t\t\t\t\t\t\t\t\t\t\t\t<div id=\"bb-desc\" style=\"max-height:920px; overflow:hidden;\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t{{ description }}
\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t<div id=\"bb-desc-shadow\" style=\"position:absolute; bottom:0; left:0; width:100%; height:100px; background:linear-gradient(to bottom, rgba(255,255,255,0), rgba(255,255,255,1) 85%); pointer-events:none;\"></div>
\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"text-center mt-4\">
\t\t\t\t\t\t\t\t\t\t\t\t\t<button type=\"button\" onclick=\"document.getElementById('bb-desc').style.maxHeight='none'; document.getElementById('bb-desc-shadow').style.display='none'; this.style.display='none';\" class=\"px-6 py-2 border border-[#6c7fd8] text-[#6c7fd8] rounded-md font-semibold\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\tView More
\t\t\t\t\t\t\t\t\t\t\t\t\t</button>
\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t{% if attribute_groups %}
\t\t\t\t\t\t\t\t\t\t\t<!-- Specification -->
\t\t\t\t\t\t\t\t\t\t\t<div id=\"specification\" class=\"tab-content hidden\">
\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"bb-inner-tabs border border-[#eee] p-[8px] lg:p-[20px] rounded-[20px] overflow-x-auto\">

\t\t\t\t\t\t\t\t\t\t\t\t\t<table class=\"w-full border border-[#eee]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% for attribute_group in attribute_groups %}

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<thead>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<tr>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<th colspan=\"2\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t    class=\"bg-[#f8f8fb] p-3 text-left border border-[#eee] font-semibold\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{{ attribute_group.name }}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</th>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</tr>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</thead>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<tbody>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% for attribute in attribute_group.attribute %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<tr>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<td class=\"p-3 border border-[#eee] w-[40%]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{{ attribute.name }}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</td>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<td class=\"p-3 border border-[#eee]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{{ attribute.text|nl2br }}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</td>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</tr>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% endfor %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</tbody>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% endfor %}
\t\t\t\t\t\t\t\t\t\t\t\t\t</table>

\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t{% endif %}

\t\t\t\t\t\t\t\t\t\t<!-- Gallery -->
\t\t\t\t\t\t\t\t\t\t<div id=\"gallery\" class=\"tab-content hidden\">
\t\t\t\t\t\t\t\t\t\t\t<div class=\"bb-inner-tabs border border-[#eee] p-[8px] lg:p-[20px] rounded-[20px]\">
\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"information overflow-x-auto rounded-xl border border-gray-200\">

\t\t\t\t\t\t\t\t\t\t\t\t\t{% if thumb %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<img src=\"{{ thumb }}\" alt=\"{{ heading_title }}\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t     class=\"w-full max-w-[800px] mx-auto\">
\t\t\t\t\t\t\t\t\t\t\t\t\t{% endif %}

\t\t\t\t\t\t\t\t\t\t\t\t\t{% if images %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% for image in images %}
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<img src=\"{{ image.thumb }}\" alt=\"{{ heading_title }}\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t     class=\"w-full max-w-[800px] mx-auto\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t{% endfor %}
\t\t\t\t\t\t\t\t\t\t\t\t\t{% endif %}

\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t<!-- Video -->
\t\t\t\t\t\t\t\t\t\t<div id=\"videos\" class=\"tab-content hidden\">
\t\t\t\t\t\t\t\t\t\t\t<div class=\"bb-inner-tabs border border-[#eee] p-[8px] lg:p-[20px] rounded-[20px]\">
\t\t\t\t\t\t\t\t\t\t\t\t<!-- Video Tutorial Section -->
\t\t\t\t\t\t\t\t\t\t\t\t<section class=\"py-8 lg:py-12\">
\t\t\t\t\t\t\t\t\t\t\t\t\t<!-- Video Grid -->
\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6\">

\t\t\t\t\t\t\t\t\t\t\t\t\t\t<!-- Video Card 1 -->
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"group bg-white rounded-3xl border border-gray-100 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-500 overflow-hidden\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"aspect-video overflow-hidden\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<iframe
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tclass=\"w-full h-full transform transition-transform duration-700 group-hover:scale-105\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tsrc=\"https://www.youtube.com/embed/f-NUHvKL6WM\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\ttitle=\"How to Use, Clean & Maintain the Walton WNR-6D6 Fridge Water Dispenser\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tallow=\"accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\treferrerpolicy=\"strict-origin-when-cross-origin\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tallowfullscreen>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</iframe>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<!-- Optional glossy overlay -->
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"pointer-events-none absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-700 bg-gradient-to-tr from-white/0 via-white/10 to-white/20\"></div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t<!-- Video Card 2 -->
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"group bg-white rounded-3xl border border-gray-100 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-500 overflow-hidden\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"aspect-video overflow-hidden\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<iframe
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tclass=\"w-full h-full transform transition-transform duration-700 group-hover:scale-105\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tsrc=\"https://www.youtube.com/embed/yMCbCMUBp4Y\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\ttitle=\"How to Operate Convertible Modes\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tallow=\"accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\treferrerpolicy=\"strict-origin-when-cross-origin\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tallowfullscreen>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</iframe>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<!-- Optional glossy overlay -->
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"pointer-events-none absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-700 bg-gradient-to-tr from-white/0 via-white/10 to-white/20\"></div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t<!-- Video Card 3 -->
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"group bg-white rounded-3xl border border-gray-100 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-500 overflow-hidden\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"aspect-video overflow-hidden\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<iframe
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tclass=\"w-full h-full transform transition-transform duration-700 group-hover:scale-105\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tsrc=\"https://www.youtube.com/embed/rTzN2lRv-nA\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\ttitle=\"How to Connect Wi-Fi\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tallow=\"accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\treferrerpolicy=\"strict-origin-when-cross-origin\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tallowfullscreen>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</iframe>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<!-- Optional glossy overlay -->
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"pointer-events-none absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-700 bg-gradient-to-tr from-white/0 via-white/10 to-white/20\"></div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t</section>


\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t<!-- Supports -->
\t\t\t\t\t\t\t\t\t\t<div id=\"supports\" class=\"tab-content hidden\">
\t\t\t\t\t\t\t\t\t\t\t<div class=\"bb-inner-tabs border border-[#eee] p-[8px] lg:p-[20px] rounded-[20px]\">
\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"w-full mx-auto rounded-3xl overflow-hidden border border-gray-200 shadow-lg bg-white font-Poppins\">

\t\t\t\t\t\t\t\t\t\t\t\t\t<!-- Main Header -->
\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"bg-gradient-to-r from-[#6c7fd8] to-[#4f46e5] px-8 py-6\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<h2 class=\"text-white text-[28px] font-bold tracking-wide uppercase\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tWarranty Information
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</h2>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<p class=\"text-white/80 text-[14px] mt-1\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tComplete coverage details for Residential & Commercial use
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</p>
\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t<!-- Warranty Cards -->
\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"grid md:grid-cols-2 gap-8 p-8\">

\t\t\t\t\t\t\t\t\t\t\t\t\t\t<!-- Residential -->
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"rounded-2xl border border-gray-200 shadow-sm overflow-hidden\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"bg-[#f3f4f6] px-6 py-4 border-b\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<h3 class=\"text-[#3d4750] text-[20px] font-bold\">Residential Use</h3>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"divide-y divide-gray-100\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"flex justify-between px-6 py-4 hover:bg-gray-50\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"font-medium text-[#3d4750]\">Replacement Guarantee</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"text-[#686e7d]\">1 Year</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"flex justify-between px-6 py-4 hover:bg-gray-50\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"font-medium text-[#3d4750]\">Main Parts (Compressor)</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"text-[#686e7d]\">12 Years</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"flex justify-between px-6 py-4 hover:bg-gray-50\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"font-medium text-[#3d4750]\">Door</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"text-[#686e7d]\">3 Years *</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"flex justify-between px-6 py-4 hover:bg-gray-50\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"font-medium text-[#3d4750]\">Spare Parts</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"text-[#686e7d]\">4 Years *</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"flex justify-between px-6 py-4 hover:bg-gray-50\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"font-medium text-[#3d4750]\">After Sales Service</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"text-[#686e7d]\">5 Years *</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t<!-- Commercial -->
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"rounded-2xl border border-gray-200 shadow-sm overflow-hidden\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"bg-[#f3f4f6] px-6 py-4 border-b\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<h3 class=\"text-[#3d4750] text-[20px] font-bold\">Commercial Use</h3>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"divide-y divide-gray-100\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"flex justify-between px-6 py-4 hover:bg-gray-50\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"font-medium text-[#3d4750]\">Main Parts (Compressor)</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"text-[#686e7d]\">4 Years</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"flex justify-between px-6 py-4 hover:bg-gray-50\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"font-medium text-[#3d4750]\">Door</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"text-[#686e7d]\">1 Year *</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"flex justify-between px-6 py-4 hover:bg-gray-50\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"font-medium text-[#3d4750]\">Spare Parts</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"text-[#686e7d]\">2 Years *</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"flex justify-between px-6 py-4 hover:bg-gray-50\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"font-medium text-[#3d4750]\">After Sales Service</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"text-[#686e7d]\">2 Years *</span>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t<!-- Exclusions -->
\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"px-8 pb-8\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"rounded-2xl border border-red-100 bg-red-50 p-6 mb-6\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<h3 class=\"text-[20px] font-bold text-red-600 mb-4\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tWarranty Does Not Cover:
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</h3>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"space-y-3 text-[15px] text-[#555] leading-[28px]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<p>• Any damage due to accident, electrical fault, natural causes, negligence or improper installation.</p>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<p>• Any damage or failure caused by unauthorized modification or alteration.</p>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<p>• Products with removed, distorted or unrecognized serial numbers.</p>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t<!-- Important Notice -->
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"rounded-2xl border border-yellow-200 bg-yellow-50 p-6\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<h3 class=\"text-[18px] font-bold text-[#3d4750] mb-3\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tImportant Notice
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</h3>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<p class=\"text-[15px] text-[#555] leading-[28px] mb-3\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tAuthority reserves the right to change, extend, correct, stop or cancel the warranty period without prior notice.
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</p>

\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<p class=\"text-[14px] italic text-[#777] leading-[26px]\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t*Warranty covers manufacturing defects in products & workmanship only, subject to verification by company personnel.
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</p>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t\t<!-- Download -->
\t\t\t\t\t\t\t\t\t\t<div id=\"download\" class=\"tab-content hidden\">
\t\t\t\t\t\t\t\t\t\t\t<div class=\"bb-inner-tabs border border-[#eee] p-[8px] lg:p-[20px] rounded-[20px]\">
\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"py-6 text-center\">
\t\t\t\t\t\t\t\t\t\t\t\t\t<a
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\thref=\"https://waltonbd.com/user-manuals/refrigerator/side-by-side-manual-5th-version-06-10-25.pdf\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\ttarget=\"_blank\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\trel=\"noopener noreferrer\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\tclass=\"inline-flex items-center gap-3 px-6 py-3 rounded-full
                                                               bg-[#6c7fd8] text-white font-semibold text-sm md:text-base
                                                               shadow-md hover:shadow-xl hover:-translate-y-1
                                                               hover:bg-[#5a6ecf]
                                                               transition-all duration-300 ease-in-out\"
\t\t\t\t\t\t\t\t\t\t\t\t\t>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<!-- Download Icon -->
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<svg xmlns=\"http://www.w3.org/2000/svg\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t     class=\"w-5 h-5\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t     fill=\"none\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t     viewBox=\"0 0 24 24\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t     stroke=\"currentColor\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t     stroke-width=\"2\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<path stroke-linecap=\"round\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t      stroke-linejoin=\"round\"
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t      d=\"M12 3v12m0 0l4-4m-4 4l-4-4m-6 8h16\"/>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</svg>
\t\t\t\t\t\t\t\t\t\t\t\t\t\tDownload User Manual
\t\t\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t</div>

\t\t\t\t\t\t\t</div>


\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</section>


\t\t\t{# {{ related }} #}
\t\t\t{{ content_bottom }}
\t\t</div>
\t\t{# {{ column_right }} #}
\t</div>
</div>
{# 
<script type=\"text/javascript\"><!--
   \$('#input-subscription').on('change', function (e) {
       var element = this;

       \$('.subscription').addClass('d-none');

       \$('#subscription-description-' + \$(element).val()).removeClass('d-none');
   });

    \$('#form-product').on('submit', function (e) {
        e.preventDefault();

        \$.ajax({
            url: 'index.php?route=checkout/cart.add&language={{ language }}',
            type: 'post',
            data: \$('#form-product').serialize(),
            dataType: 'json',
            contentType: 'application/x-www-form-urlencoded',
            cache: false,
            processData: false,
            beforeSend: function () {
                \$('#button-cart').button('loading');
            },
            complete: function () {
                \$('#button-cart').button('reset');
            },
            success: function (json) {
                console.log(json);

                \$('#form-product').find('.is-invalid').removeClass('is-invalid');
                \$('#form-product').find('.invalid-feedback').removeClass('d-block');

                if (json['error']) {
                    for (key in json['error']) {
                        \$('#input-' + key.replaceAll('_', '-')).addClass('is-invalid').find('.form-control, .form-select, .form-check-input, .form-check-label').addClass('is-invalid');
                        \$('#error-' + key.replaceAll('_', '-')).html(json['error'][key]).addClass('d-block');
                    }
                }

                if (json['success']) {
                    \$('#alert').prepend('<div class=\"alert alert-success alert-dismissible\"><i class=\"fa-solid fa-circle-check\"></i> ' + json['success'] + ' <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\"></button></div>');

                    \$('#cart').load('index.php?route=common/cart.info&language={{ language }}');
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                console.log(thrownError + \"\\r\\n\" + xhr.statusText + \"\\r\\n\" + xhr.responseText);
            }
        });
    });

</script> #}

<script type=\"text/javascript\"><!--
   \$('#input-subscription').on('change', function(e) {
      var element = this;

      \$('.subscription').addClass('d-none');

      \$('#subscription-description-' + \$(element).val()).removeClass('d-none');
   });

   \$('#form-product').on('submit', function(e) {
      e.preventDefault();

      \$.ajax({
         url: 'index.php?route=checkout/cart.add&language={{ language }}',
         type: 'post',
         data: \$('#form-product').serialize(),
         dataType: 'json',
         contentType: 'application/x-www-form-urlencoded',
         cache: false,
         processData: false,
         beforeSend: function() {
               \$('#button-cart').button('loading');
         },
         complete: function() {
               \$('#button-cart').button('reset');
         },
         success: function(json) {
               console.log(json);

               \$('#form-product').find('.is-invalid').removeClass('is-invalid');
               \$('#form-product').find('.invalid-feedback').removeClass('d-block');

               if (json['error']) {
                  for (key in json['error']) {
                     \$('#input-' + key.replaceAll('_', '-')).addClass('is-invalid').find('.form-control, .form-select, .form-check-input, .form-check-label').addClass('is-invalid');
                     \$('#error-' + key.replaceAll('_', '-')).html(json['error'][key]).addClass('d-block');
                  }
               }

               if (json['success']) {
                  \$('#alert').prepend('<div class=\"alert alert-success alert-dismissible\"><i class=\"fa-solid fa-circle-check\"></i> ' + json['success'] + ' <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\"></button></div>');

                  \$('#cart').load('index.php?route=common/cart.info&language={{ language }}');
               }
         },
         error: function(xhr, ajaxOptions, thrownError) {
               console.log(thrownError + \"\\r\\n\" + xhr.statusText + \"\\r\\n\" + xhr.responseText);
         }
      });
   });

   var bbVariantCombosEl = document.getElementById('bb-variant-combos');
   var bbVariantCombos = bbVariantCombosEl ? JSON.parse(bbVariantCombosEl.textContent) : [];
   var \$bbVariantGroups = \$('.bb-variant-group');
   var bbVariantTotalGroups = \$bbVariantGroups.length;
   var bbVariantSelected = {};

   \$('.bb-variant-swatch.bb-active').each(function() {
      bbVariantSelected[\$(this).data('option-id')] = \$(this).data('value-id');
   });

   // Does at least one real variant combo match every key/value in \"test\"?
   function bbVariantReachable(test) {
      return bbVariantCombos.some(function(combo) {
         for (var key in test) {
            if (String(combo.variant[key]) !== String(test[key])) {
               return false;
            }
         }

         return true;
      });
   }

   // Cascade from \"skipIndex\" (-1 = no anchor, just validate) to every OTHER group,
   // auto-selecting the first available/compatible value in each when autoSelect is true.
   function bbCascade(skipIndex, autoSelect) {
      var cumulative = {};

      if (skipIndex !== -1) {
         var anchor_option_id = \$bbVariantGroups.eq(skipIndex).find('.bb-variant-swatch').first().data('option-id');

         if (bbVariantSelected[anchor_option_id] !== undefined) {
            cumulative[anchor_option_id] = bbVariantSelected[anchor_option_id];
         }
      }

      \$bbVariantGroups.each(function(idx) {
         if (idx === skipIndex) {
            return;
         }

         var \$group = \$(this);
         var option_id = \$group.find('.bb-variant-swatch').first().data('option-id');

         \$group.find('.bb-variant-swatch').each(function() {
            var test = \$.extend({}, cumulative);

            test[option_id] = \$(this).data('value-id');

            \$(this).toggle(bbVariantReachable(test));
         });

         var \$active = \$group.find('.bb-variant-swatch.bb-active');

         if (\$active.length && \$active.is(':hidden')) {
            \$active.removeClass('bb-active border-[#6c7fd8] bg-[#f7f8ff]').addClass('border-[#eee]');

            delete bbVariantSelected[option_id];

            \$active = \$();
         }

         if (!\$active.length && autoSelect) {
            var \$first = \$group.find('.bb-variant-swatch:visible').first();

            if (\$first.length) {
               \$group.find('.bb-variant-swatch').removeClass('bb-active border-[#6c7fd8] bg-[#f7f8ff]').addClass('border-[#eee]');
               \$first.removeClass('border-[#eee]').addClass('bb-active border-[#6c7fd8] bg-[#f7f8ff]');

               bbVariantSelected[option_id] = \$first.data('value-id');

               \$active = \$first;
            }
         }

         if (\$active.length) {
            cumulative[option_id] = bbVariantSelected[option_id];
         }
      });
   }

   // Exact-match combos (same option count, same values) for \"test\".
   function bbMatchingCombos(test) {
      var testKeys = Object.keys(test);

      return bbVariantCombos.filter(function(combo) {
         if (Object.keys(combo.variant).length !== testKeys.length) {
            return false;
         }

         for (var key in test) {
            if (String(combo.variant[key]) !== String(test[key])) {
               return false;
            }
         }

         return true;
      });
   }

   function bbUpdateLastGroupPrices() {
      if (!\$bbVariantGroups.length) {
         return;
      }

      var \$lastGroup = \$bbVariantGroups.last();
      var last_option_id = \$lastGroup.find('.bb-variant-swatch').first().data('option-id');

      var base = {};

      for (var key in bbVariantSelected) {
         if (String(key) !== String(last_option_id)) {
            base[key] = bbVariantSelected[key];
         }
      }

      \$lastGroup.find('.bb-variant-swatch').each(function() {
         var test = \$.extend({}, base);

         test[last_option_id] = \$(this).data('value-id');

         var matches = bbMatchingCombos(test);
         var \$priceEl = \$(this).find('.bb-variant-swatch-price');

         if (matches.length === 1 && matches[0].price_formatted) {
            \$priceEl.text(matches[0].price_formatted).show();
         } else {
            \$priceEl.text('').hide();
         }
      });
   }

   bbCascade(-1, false);
   bbUpdateLastGroupPrices();

   \$('.bb-variant-swatch').on('click', function() {
      var swatch = this;
      var \$group = \$(swatch).closest('.bb-variant-group');
      var index = \$bbVariantGroups.index(\$group);
      var option_id = \$(swatch).data('option-id');
      var value_id = \$(swatch).data('value-id');

      if (\$(swatch).hasClass('bb-active') || !\$(swatch).is(':visible')) {
         return;
      }

      bbVariantSelected[option_id] = value_id;

      \$group.find('.bb-variant-swatch').removeClass('bb-active border-[#6c7fd8] bg-[#f7f8ff]').addClass('border-[#eee]');
      \$(swatch).removeClass('border-[#eee]').addClass('bb-active border-[#6c7fd8] bg-[#f7f8ff]');

      bbCascade(index, true);
      bbUpdateLastGroupPrices();

      if (Object.keys(bbVariantSelected).length !== bbVariantTotalGroups) {
         return;
      }

      var matches = bbMatchingCombos(bbVariantSelected);

      if (matches.length && matches[0].href) {
         \$('.bb-loader').stop(true).css({ display: 'flex', opacity: 1 });
         \$('.bb-variant-swatch').css({ 'pointer-events': 'none', opacity: 0.5 });

         window.location.href = matches[0].href;
      }
   });

</script>
<script>
/* =========================================
   Custom Select
========================================= */

function initCustomSelect(\$this) {

    if (\$this.parent(\".select\").length) {
        return;
    }

    var selectOptions = \$this.children(\"option\").length;

    \$this.wrap('<div class=\"select\"></div>');

    \$this.after('<div class=\"custom-select\"></div>');

    var \$customSelect = \$this.next(\".custom-select\");

    \$customSelect.text(
        \$this.children(\"option:selected\").text()
    );

    var \$optionlist = \$(\"<ul />\", {
        class: \"select-options\"
    }).insertAfter(\$customSelect);

    for (var i = 0; i < selectOptions; i++) {

        \$(\"<li />\", {
            text: \$this.children(\"option\").eq(i).text(),
            rel: \$this.children(\"option\").eq(i).val()
        }).appendTo(\$optionlist);
    }

    \$customSelect.on(\"click\", function (e) {

        e.stopPropagation();

        if (\$this.prop(\"disabled\")) {
            return;
        }

        \$(\".custom-select\")
            .not(this)
            .removeClass(\"active\")
            .next(\".select-options\")
            .hide();

        \$(this)
            .toggleClass(\"active\")
            .next(\".select-options\")
            .slideToggle();
    });

    \$optionlist.on(\"click\", \"li\", function (e) {

        e.stopPropagation();

        if (\$this.prop(\"disabled\")) {
            return;
        }

        var val = \$(this).attr(\"rel\");

        \$customSelect
            .text(\$(this).text())
            .removeClass(\"active\");

        \$this.val(val).trigger(\"change\");

        \$optionlist.hide();
    });

    \$(document).on(\"click\", function () {

        \$customSelect.removeClass(\"active\");

        \$optionlist.hide();
    });
}


/* =========================================
   Rebuild Custom Select
========================================= */

function refreshCustomSelect(\$select) {

    var \$wrapper = \$select.parent(\".select\");

    if (!\$wrapper.length) {
        return;
    }

    var \$customSelect = \$wrapper.children(\".custom-select\");
    var \$optionlist = \$wrapper.children(\".select-options\");

    /* Remove old options */

    \$optionlist.empty();

    /* Add new options */

    \$select.children(\"option\").each(function () {

        \$(\"<li />\", {
            text: \$(this).text(),
            rel: \$(this).val()
        }).appendTo(\$optionlist);

    });

    /* Update selected text */

    \$customSelect.text(
        \$select.children(\"option:selected\").text()
    );
}


/* =========================================
   Initialize Selects
========================================= */

\$(\"select\").each(function () {

    initCustomSelect(\$(this));

});



/* =========================================
   District → Area
========================================= */

\$(document).on(\"change\", \"#distributor-district\", function () {

    var district = \$(this).val();

    var \$areaSelect = \$(\"#distributor-area\");
    var \$distributorSelect = \$(\"#distributor-list\");


    /* Reset Area */

    \$areaSelect
        .html(
            '<option value=\"\" selected disabled>Loading Area...</option>'
        )
        .prop(\"disabled\", true);

    refreshCustomSelect(\$areaSelect);


    /* Reset Distributor */

    \$distributorSelect
        .html(
            '<option value=\"\" selected disabled>Select Distributor</option>'
        )
        .prop(\"disabled\", true);

    refreshCustomSelect(\$distributorSelect);


    if (!district) {
        return;
    }


    \$.ajax({

        url: \"index.php?route=extension/blueberry/common/distributor.getAreas\",

        type: \"GET\",

        dataType: \"json\",

        data: {
            district: district
        },

        success: function (json) {

            console.log(\"Area Response:\", json);


            \$areaSelect.empty();

            \$areaSelect.append(
                '<option value=\"\" selected disabled>Select Your Area</option>'
            );


            if (json.areas && json.areas.length > 0) {

                \$.each(json.areas, function (index, area) {

                    \$areaSelect.append(
                        \$(\"<option>\", {
                            value: area.thana,
                            text: area.thana
                        })
                    );

                });

                \$areaSelect.prop(\"disabled\", false);

            } else {

                \$areaSelect
                    .html(
                        '<option value=\"\" selected disabled>No Area Found</option>'
                    )
                    .prop(\"disabled\", true);
            }


            /* IMPORTANT:
               Update custom dropdown */
            refreshCustomSelect(\$areaSelect);

        },


        error: function (xhr, status, error) {

            console.log(\"Area AJAX Error:\", error);
            console.log(\"Response:\", xhr.responseText);


            \$areaSelect
                .html(
                    '<option value=\"\" selected disabled>Unable to load Area</option>'
                )
                .prop(\"disabled\", true);

            refreshCustomSelect(\$areaSelect);
        }

    });

});



/* =========================================
   Area → Distributor
========================================= */

\$(document).on(\"change\", \"#distributor-area\", function () {

    var district = \$(\"#distributor-district\").val();

    var thana = \$(this).val();

    var \$distributorSelect = \$(\"#distributor-list\");


    \$distributorSelect
        .html(
            '<option value=\"\" selected disabled>Loading Distributor...</option>'
        )
        .prop(\"disabled\", true);

    refreshCustomSelect(\$distributorSelect);


    if (!district || !thana) {
        return;
    }


    \$.ajax({

        url: \"index.php?route=extension/blueberry/common/distributor.getDistributors\",

        type: \"GET\",

        dataType: \"json\",

        data: {
            district: district,
            thana: thana
        },

        success: function (json) {

\t\t\t\$distributorSelect.empty();

\t\t\tif (json.distributors && json.distributors.length > 0) {

\t\t\t\t\$distributorSelect.append(
\t\t\t\t\t'<option value=\"\" selected disabled>Select Distributor</option>'
\t\t\t\t);

\t\t\t\t\$.each(json.distributors, function (index, distributor) {

\t\t\t\t\tvar distributorText = distributor.name;

\t\t\t\t\t// if (distributor.address) {
\t\t\t\t\t// \tdistributorText += \" - \" + distributor.address;
\t\t\t\t\t// }

\t\t\t\t\t\$distributorSelect.append(
\t\t\t\t\t\t\$(\"<option>\", {
\t\t\t\t\t\t\tvalue: distributor.id,
\t\t\t\t\t\t\ttext: distributorText,
\t\t\t\t\t\t\t\"data-name\": distributor.name,
\t\t\t\t\t\t\t\"data-address\": distributor.address || \"\",
\t\t\t\t\t\t\t\"data-mobile\": distributor.mobile || \"\"
\t\t\t\t\t\t})
\t\t\t\t\t);

\t\t\t\t});

\t\t\t\t\$distributorSelect.prop(\"disabled\", false);

\t\t\t} else {

\t\t\t\t\$distributorSelect
\t\t\t\t\t.html(
\t\t\t\t\t\t'<option value=\"\" selected disabled>No Distributor Found</option>'
\t\t\t\t\t)
\t\t\t\t\t.prop(\"disabled\", true);
\t\t\t}

\t\t\trefreshCustomSelect(\$distributorSelect);
\t\t},


        error: function (xhr, status, error) {

            console.log(
                \"Distributor AJAX Error:\",
                error
            );

            console.log(
                \"Response:\",
                xhr.responseText
            );


            \$distributorSelect
                .html(
                    '<option value=\"\" selected disabled>Unable to load Distributor</option>'
                )
                .prop(\"disabled\", true);

            refreshCustomSelect(\$distributorSelect);
        }

    });

});
\$(document).on(\"change\", \"#distributor-list\", function () {

    var \$selected = \$(this).find(\"option:selected\");

    var name = \$selected.attr(\"data-name\") || \"\";
    var address = \$selected.attr(\"data-address\") || \"\";
    var mobile = \$selected.attr(\"data-mobile\") || \"\";

    if (!name) {
        \$(\"#distributor-details\").addClass(\"hidden\");
        return;
    }

    \$(\"#distributor-name\").text(name);

    \$(\"#distributor-address\").text(
        address || \"N/A\"
    );

    \$(\"#distributor-mobile\")
        .text(mobile || \"N/A\")
        .attr(
            \"href\",
            mobile ? \"tel:\" + mobile : \"#\"
        );

    \$(\"#distributor-details\").removeClass(\"hidden\");
});
</script>
{{ footer }}
", "extension/blueberry/catalog/view/template/product/product.twig", "D:\\XAMPP\\htdocs\\final-demo\\extension\\blueberry\\catalog\\view\\template\\product\\product.twig");
    }
}
