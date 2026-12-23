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

/* extension/blueberry/catalog/view/template/product/quickview.twig */
class __TwigTemplate_00c7d75766a2117be573c855dddc0ec1 extends Template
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
        yield "<!-- Quick view Modal -->
";
        // line 3
        yield "<div class=\"bb-modal quickview-modal max-[575px]:w-full fixed top-[45%] max-[767px]:top-[50%] left-[50%] z-[30] max-[767px]:w-full hidden max-[767px]:max-h-full max-[767px]:overflow-y-auto\">
\t<div class=\"bb-modal-dialog h-full my-[0%] mx-auto max-w-[700px] w-[700px] max-[991px]:max-w-[650px] max-[991px]:w-[650px] max-[767px]:w-[80%] max-[767px]:h-auto max-[767px]:max-w-[80%] max-[767px]:m-[0] max-[767px]:py-[35px] max-[767px]:mx-auto max-[575px]:w-[90%] transition-transform duration-[0.3s] ease-out cr-fadeOutUp\">
\t\t<div class=\"modal-content p-[24px] relative bg-[#fff] rounded-[20px] overflow-hidden\">
\t\t\t<button type=\"button\" class=\"bb-quickview-close transition-all duration-[0.3s] ease-in-out w-[16px] h-[20px] absolute top-[-5px] right-[27px] bg-[#e04e4eb3] rounded-[10px] cursor-pointer hover:bg-[#e04e4e]\" title=\"Close\"></button>
\t\t\t<div class=\"modal-body mx-[-12px] max-[767px]:mx-[0]\">
\t\t\t\t<div class=\"flex flex-wrap mx-[-12px] mb-[-24px]\">
\t\t\t\t\t<div class=\"min-[768px]:w-[41.66%] min-[576px]:w-full px-[12px] mb-[24px]\">
\t\t\t\t\t\t<div class=\"single-pro-img single-pro-img-no-sidebar h-full border-[1px] border-solid border-[#eee] overflow-hidden rounded-[20px]\">
\t\t\t\t\t\t\t<div class=\"single-product-scroll h-full\">
\t\t\t\t\t\t\t\t<div class=\"single-slide zoom-image-hover h-full bg-[#fff] flex items-center\">
\t\t\t\t\t\t\t\t\t<img class=\"img-responsive max-w-full block\" src=\"";
        // line 13
        yield ($context["thumb"] ?? null);
        yield "\" alt=\"";
        yield ($context["name"] ?? null);
        yield "\">
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t\t<div class=\"min-[768px]:w-[58.33%] min-[576px]:w-full px-[12px] mb-[24px]\">
\t\t\t\t\t\t<div class=\"quickview-pro-content\">
\t\t\t\t\t\t\t<h5 class=\"bb-quick-title\">
\t\t\t\t\t\t\t\t<a href=\"\" class=\"font-Poppins tracking-[0.03rem] mb-[10px] block text-[#3d4750] text-[20px] leading-[30px] font-medium\">";
        // line 21
        yield ($context["name"] ?? null);
        yield "</a>
\t\t\t\t\t\t\t</h5>
\t\t\t\t\t\t\t<div class=\"bb-quickview-desc mb-[10px] text-[15px] leading-[24px] text-[#777] font-light\">

\t\t\t\t\t\t\t\t<ul class=\"font-Poppins text-[14px] text-[#686e7d] font-light leading-[28px] tracking-[0.03rem] list-disc pl-5 space-y-1\">

\t\t\t\t\t\t\t\t\t";
        // line 27
        if (($context["short_description_attribute"] ?? null)) {
            // line 28
            yield "\t\t\t\t\t\t\t\t\t\t";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["short_description_attribute"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["attribute"]) {
                // line 29
                yield "\t\t\t\t\t\t\t\t\t\t\t<li> ";
                yield CoreExtension::getAttribute($this->env, $this->source, $context["attribute"], "name", [], "any", false, false, false, 29);
                yield " : ";
                yield Twig\Extension\CoreExtension::nl2br($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["attribute"], "text", [], "any", false, false, false, 29), "html", null, true));
                yield " </li>
\t\t\t\t\t\t\t\t\t\t";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['attribute'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 31
            yield "\t\t\t\t\t\t\t\t\t";
        }
        // line 32
        yield "\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t<div class=\"bb-quickview-price pt-[5px] pb-[10px] flex items-center justify-left\">
\t\t\t\t\t\t\t\t<span class=\"new-price px-[3px] text-[16px] text-[#686e7d] font-bold\">";
        // line 35
        yield ($context["price"] ?? null);
        yield "</span>
\t\t\t\t\t\t\t\t<span class=\"old-price px-[3px] text-[14px] text-[#686e7d] line-through\">";
        // line 36
        yield ($context["special"] ?? null);
        yield "</span>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t";
        // line 38
        if (($context["tags"] ?? null)) {
            // line 39
            yield "\t\t\t\t\t\t\t\t<div class=\"bb-pro-variation mt-[15px] mb-[25px]\">
\t\t\t\t\t\t\t\t\t<ul class=\"flex flex-wrap m-[-2px]\">
\t\t\t\t\t\t\t\t\t\t";
            // line 41
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["tags"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["tag"]) {
                // line 42
                yield "\t\t\t\t\t\t\t\t\t\t\t<li class=\"h-[22px] m-[2px] py-[2px] px-[8px] cursor-pointer border-[1px] border-solid border-[#eee] text-[#777] flex items-center justify-center text-[12px] leading-[22px] rounded-[20px] font-normal active\">
\t\t\t\t\t\t\t\t\t\t\t\t<a href=\"";
                // line 43
                yield CoreExtension::getAttribute($this->env, $this->source, $context["tag"], "href", [], "any", false, false, false, 43);
                yield "\" class=\"bb-opt-sz font-Poppins text-[12px] leading-[22px] font-normal text-[#777] tracking-[0.03rem]\" data-tooltip=\"Small\">";
                yield CoreExtension::getAttribute($this->env, $this->source, $context["tag"], "tag", [], "any", false, false, false, 43);
                yield "</a>
\t\t\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t\t";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['tag'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 46
            yield "\t\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t";
        }
        // line 49
        yield "\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</div>
\t\t</div>
\t</div>
</div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "extension/blueberry/catalog/view/template/product/quickview.twig";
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
        return array (  143 => 49,  138 => 46,  127 => 43,  124 => 42,  120 => 41,  116 => 39,  114 => 38,  109 => 36,  105 => 35,  100 => 32,  97 => 31,  86 => 29,  81 => 28,  79 => 27,  70 => 21,  57 => 13,  45 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!-- Quick view Modal -->
{# <div class=\"bb-modal-overlay w-full h-screen hidden fixed top-0 left-0 z-[26] bg-[#000000b3]\"></div> #}
<div class=\"bb-modal quickview-modal max-[575px]:w-full fixed top-[45%] max-[767px]:top-[50%] left-[50%] z-[30] max-[767px]:w-full hidden max-[767px]:max-h-full max-[767px]:overflow-y-auto\">
\t<div class=\"bb-modal-dialog h-full my-[0%] mx-auto max-w-[700px] w-[700px] max-[991px]:max-w-[650px] max-[991px]:w-[650px] max-[767px]:w-[80%] max-[767px]:h-auto max-[767px]:max-w-[80%] max-[767px]:m-[0] max-[767px]:py-[35px] max-[767px]:mx-auto max-[575px]:w-[90%] transition-transform duration-[0.3s] ease-out cr-fadeOutUp\">
\t\t<div class=\"modal-content p-[24px] relative bg-[#fff] rounded-[20px] overflow-hidden\">
\t\t\t<button type=\"button\" class=\"bb-quickview-close transition-all duration-[0.3s] ease-in-out w-[16px] h-[20px] absolute top-[-5px] right-[27px] bg-[#e04e4eb3] rounded-[10px] cursor-pointer hover:bg-[#e04e4e]\" title=\"Close\"></button>
\t\t\t<div class=\"modal-body mx-[-12px] max-[767px]:mx-[0]\">
\t\t\t\t<div class=\"flex flex-wrap mx-[-12px] mb-[-24px]\">
\t\t\t\t\t<div class=\"min-[768px]:w-[41.66%] min-[576px]:w-full px-[12px] mb-[24px]\">
\t\t\t\t\t\t<div class=\"single-pro-img single-pro-img-no-sidebar h-full border-[1px] border-solid border-[#eee] overflow-hidden rounded-[20px]\">
\t\t\t\t\t\t\t<div class=\"single-product-scroll h-full\">
\t\t\t\t\t\t\t\t<div class=\"single-slide zoom-image-hover h-full bg-[#fff] flex items-center\">
\t\t\t\t\t\t\t\t\t<img class=\"img-responsive max-w-full block\" src=\"{{ thumb }}\" alt=\"{{ name }}\">
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t\t<div class=\"min-[768px]:w-[58.33%] min-[576px]:w-full px-[12px] mb-[24px]\">
\t\t\t\t\t\t<div class=\"quickview-pro-content\">
\t\t\t\t\t\t\t<h5 class=\"bb-quick-title\">
\t\t\t\t\t\t\t\t<a href=\"\" class=\"font-Poppins tracking-[0.03rem] mb-[10px] block text-[#3d4750] text-[20px] leading-[30px] font-medium\">{{ name }}</a>
\t\t\t\t\t\t\t</h5>
\t\t\t\t\t\t\t<div class=\"bb-quickview-desc mb-[10px] text-[15px] leading-[24px] text-[#777] font-light\">

\t\t\t\t\t\t\t\t<ul class=\"font-Poppins text-[14px] text-[#686e7d] font-light leading-[28px] tracking-[0.03rem] list-disc pl-5 space-y-1\">

\t\t\t\t\t\t\t\t\t{% if short_description_attribute %}
\t\t\t\t\t\t\t\t\t\t{% for attribute in short_description_attribute %}
\t\t\t\t\t\t\t\t\t\t\t<li> {{ attribute.name }} : {{ attribute.text|nl2br }} </li>
\t\t\t\t\t\t\t\t\t\t{% endfor %}
\t\t\t\t\t\t\t\t\t{% endif %}
\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t<div class=\"bb-quickview-price pt-[5px] pb-[10px] flex items-center justify-left\">
\t\t\t\t\t\t\t\t<span class=\"new-price px-[3px] text-[16px] text-[#686e7d] font-bold\">{{ price }}</span>
\t\t\t\t\t\t\t\t<span class=\"old-price px-[3px] text-[14px] text-[#686e7d] line-through\">{{ special }}</span>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t{% if tags %}
\t\t\t\t\t\t\t\t<div class=\"bb-pro-variation mt-[15px] mb-[25px]\">
\t\t\t\t\t\t\t\t\t<ul class=\"flex flex-wrap m-[-2px]\">
\t\t\t\t\t\t\t\t\t\t{% for tag in tags %}
\t\t\t\t\t\t\t\t\t\t\t<li class=\"h-[22px] m-[2px] py-[2px] px-[8px] cursor-pointer border-[1px] border-solid border-[#eee] text-[#777] flex items-center justify-center text-[12px] leading-[22px] rounded-[20px] font-normal active\">
\t\t\t\t\t\t\t\t\t\t\t\t<a href=\"{{ tag.href }}\" class=\"bb-opt-sz font-Poppins text-[12px] leading-[22px] font-normal text-[#777] tracking-[0.03rem]\" data-tooltip=\"Small\">{{ tag.tag }}</a>
\t\t\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t\t{% endfor %}
\t\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t{% endif %}
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</div>
\t\t</div>
\t</div>
</div>
", "extension/blueberry/catalog/view/template/product/quickview.twig", "D:\\XAMPP\\htdocs\\final-demo\\extension\\blueberry\\catalog\\view\\template\\product\\quickview.twig");
    }
}
