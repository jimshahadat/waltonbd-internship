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

/* extension/blueberry/catalog/view/template/common/menu.twig */
class __TwigTemplate_e24f54633465111c8d27f65006cc2b9a56cede0654bb9c09c64ee43c5d7d4606 extends Template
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
        if (($context["categories"] ?? null)) {
            // line 2
            yield "\t<ul class=\"hidden lg:grid lg:grid-cols-4 gap-2 lg:py-4 sub-menu w-full min-w-[auto] static opacity-100\">
\t\t";
            // line 3
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["categories"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["category"]) {
                // line 4
                yield "\t\t\t<li class=\"flex items-center leading-[28px] relative\">
\t\t\t\t<a href=\"";
                // line 5
                yield CoreExtension::getAttribute($this->env, $this->source, $context["category"], "href", [], "any", false, false, false, 5);
                yield "\"
\t\t\t\t   class=\"transition-all duration-[0.3s] ease-in-out font-Poppins py-[10px] leading-[22px] text-[14px] font-normal tracking-[0.03rem] text-[#686e7d] hover:text-[#6c7fd8] capitalize\">
\t\t\t\t\t";
                // line 7
                yield CoreExtension::getAttribute($this->env, $this->source, $context["category"], "name", [], "any", false, false, false, 7);
                yield "
\t\t\t\t</a>
\t\t\t</li>
\t\t";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['category'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 11
            yield "\t</ul>
";
        }
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "extension/blueberry/catalog/view/template/common/menu.twig";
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
        return array (  69 => 11,  59 => 7,  54 => 5,  51 => 4,  47 => 3,  44 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% if categories %}
\t<ul class=\"hidden lg:grid lg:grid-cols-4 gap-2 lg:py-4 sub-menu w-full min-w-[auto] static opacity-100\">
\t\t{% for category in categories %}
\t\t\t<li class=\"flex items-center leading-[28px] relative\">
\t\t\t\t<a href=\"{{ category.href }}\"
\t\t\t\t   class=\"transition-all duration-[0.3s] ease-in-out font-Poppins py-[10px] leading-[22px] text-[14px] font-normal tracking-[0.03rem] text-[#686e7d] hover:text-[#6c7fd8] capitalize\">
\t\t\t\t\t{{ category.name }}
\t\t\t\t</a>
\t\t\t</li>
\t\t{% endfor %}
\t</ul>
{% endif %}
", "extension/blueberry/catalog/view/template/common/menu.twig", "C:\\xampp\\htdocs\\final-demo\\extension\\blueberry\\catalog\\view\\template\\common\\menu.twig");
    }
}
