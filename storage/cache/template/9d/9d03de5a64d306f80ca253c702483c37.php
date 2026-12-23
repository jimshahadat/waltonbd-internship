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

/* extension/blueberry/catalog/view/template/product/related_item.twig */
class __TwigTemplate_b4603f5d1928beff4496b6ff18311897 extends Template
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
        yield "<div class=\"w-full mb-[10px]\">
\t<div class=\"group p-[10px] overflow-hidden bg-[#f8f8fb] border border-[#eee] rounded-[12px] flex items-center
                transition-all duration-300 hover:shadow-xl hover:-translate-y-1 hover:bg-white\">
        <span class=\"pro-img mr-[10px] overflow-hidden rounded-[10px]\">
            <img src=\"";
        // line 5
        yield ($context["thumb"] ?? null);
        yield "\" alt=\"";
        yield ($context["name"] ?? null);
        yield "\" title=\"";
        yield ($context["name"] ?? null);
        yield "\"
                 class=\"w-[100px] border border-[#eee] rounded-[10px]
                        transition-all duration-300 group-hover:scale-110\">
        </span>
\t\t<div class=\"side-contact flex flex-col\">
\t\t\t<h4 class=\"text-[15px]\">
\t\t\t\t<a href=\"";
        // line 11
        yield ($context["href"] ?? null);
        yield "\">
\t\t\t\t\t<p class=\"font-Poppins text-[15px] leading-[24px] font-medium text-[#3d4750]
                            transition-all duration-300 group-hover:text-[#6c7fd8]\">
\t\t\t\t\t\t";
        // line 14
        yield ($context["name"] ?? null);
        yield "
\t\t\t\t\t</p>
\t\t\t\t\t<p class=\"text-[16px] font-bold text-[#686e7d]
                            transition-all duration-300 group-hover:text-black\">
\t\t\t\t\t\t";
        // line 18
        yield ($context["price"] ?? null);
        yield "
\t\t\t\t\t\t ";
        // line 19
        if (($context["tax_class_id"] ?? null)) {
            // line 20
            yield "\t\t\t\t\t\t\t<span class=\"price-tax\">+ VAT</span>
\t\t\t\t\t\t";
        }
        // line 22
        yield "\t\t\t\t\t</p>
\t\t\t\t</a>
\t\t\t</h4>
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
        return "extension/blueberry/catalog/view/template/product/related_item.twig";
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
        return array (  84 => 22,  80 => 20,  78 => 19,  74 => 18,  67 => 14,  61 => 11,  48 => 5,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<div class=\"w-full mb-[10px]\">
\t<div class=\"group p-[10px] overflow-hidden bg-[#f8f8fb] border border-[#eee] rounded-[12px] flex items-center
                transition-all duration-300 hover:shadow-xl hover:-translate-y-1 hover:bg-white\">
        <span class=\"pro-img mr-[10px] overflow-hidden rounded-[10px]\">
            <img src=\"{{ thumb }}\" alt=\"{{ name }}\" title=\"{{ name }}\"
                 class=\"w-[100px] border border-[#eee] rounded-[10px]
                        transition-all duration-300 group-hover:scale-110\">
        </span>
\t\t<div class=\"side-contact flex flex-col\">
\t\t\t<h4 class=\"text-[15px]\">
\t\t\t\t<a href=\"{{ href }}\">
\t\t\t\t\t<p class=\"font-Poppins text-[15px] leading-[24px] font-medium text-[#3d4750]
                            transition-all duration-300 group-hover:text-[#6c7fd8]\">
\t\t\t\t\t\t{{ name }}
\t\t\t\t\t</p>
\t\t\t\t\t<p class=\"text-[16px] font-bold text-[#686e7d]
                            transition-all duration-300 group-hover:text-black\">
\t\t\t\t\t\t{{ price }}
\t\t\t\t\t\t {% if tax_class_id %}
\t\t\t\t\t\t\t<span class=\"price-tax\">+ VAT</span>
\t\t\t\t\t\t{% endif %}
\t\t\t\t\t</p>
\t\t\t\t</a>
\t\t\t</h4>
\t\t</div>
\t</div>
</div>
", "extension/blueberry/catalog/view/template/product/related_item.twig", "D:\\XAMPP\\htdocs\\final-demo\\extension\\blueberry\\catalog\\view\\template\\product\\related_item.twig");
    }
}
