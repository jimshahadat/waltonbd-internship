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

/* extension/blueberry/catalog/view/template/module/category.twig */
class __TwigTemplate_4a03b1687506486aa54270d1e3a0db23 extends Template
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
        yield "<div class=\"rounded-lg border border-gray-200 overflow-hidden\">

    ";
        // line 3
        $context["count"] = 0;
        // line 4
        yield "
    ";
        // line 5
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["categories"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["category"]) {
            // line 6
            yield "        ";
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["category"], "category_id", [], "any", false, false, false, 6) == ($context["category_id"] ?? null))) {
                // line 7
                yield "
            <a href=\"";
                // line 8
                yield CoreExtension::getAttribute($this->env, $this->source, $context["category"], "href", [], "any", false, false, false, 8);
                yield "\"
               class=\"block px-4 py-3 text-sm font-medium text-white bg-blue-600 border-b border-gray-200\">
                ";
                // line 10
                yield CoreExtension::getAttribute($this->env, $this->source, $context["category"], "name", [], "any", false, false, false, 10);
                yield "
            </a>

            ";
                // line 13
                if (CoreExtension::getAttribute($this->env, $this->source, $context["category"], "children", [], "any", false, false, false, 13)) {
                    // line 14
                    yield "                ";
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["category"], "children", [], "any", false, false, false, 14));
                    foreach ($context['_seq'] as $context["_key"] => $context["child"]) {
                        // line 15
                        yield "                    ";
                        $context["count"] = (($context["count"] ?? null) + 1);
                        // line 16
                        yield "
                    <div class=\"child-item ";
                        // line 17
                        if ((($context["count"] ?? null) > 6)) {
                            yield "hidden";
                        }
                        yield "\">
                        ";
                        // line 18
                        if ((CoreExtension::getAttribute($this->env, $this->source, $context["child"], "category_id", [], "any", false, false, false, 18) == ($context["child_id"] ?? null))) {
                            // line 19
                            yield "                            <a href=\"";
                            yield CoreExtension::getAttribute($this->env, $this->source, $context["child"], "href", [], "any", false, false, false, 19);
                            yield "\"
                               class=\"block pl-8 pr-4 py-3 text-sm text-white bg-blue-500 border-b border-gray-200\">
                                - ";
                            // line 21
                            yield CoreExtension::getAttribute($this->env, $this->source, $context["child"], "name", [], "any", false, false, false, 21);
                            yield "
                            </a>
                        ";
                        } else {
                            // line 24
                            yield "                            <a href=\"";
                            yield CoreExtension::getAttribute($this->env, $this->source, $context["child"], "href", [], "any", false, false, false, 24);
                            yield "\"
                               class=\"block pl-8 pr-4 py-3 text-sm text-gray-700 hover:bg-gray-50 border-b border-gray-200 transition\">
                                - ";
                            // line 26
                            yield CoreExtension::getAttribute($this->env, $this->source, $context["child"], "name", [], "any", false, false, false, 26);
                            yield "
                            </a>
                        ";
                        }
                        // line 29
                        yield "                    </div>

                ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_key'], $context['child'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 32
                    yield "            ";
                }
                // line 33
                yield "
        ";
            }
            // line 35
            yield "    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['category'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 36
        yield "
    ";
        // line 37
        if ((($context["count"] ?? null) > 8)) {
            // line 38
            yield "        <button id=\"toggleCategories\"
                class=\"w-full py-3 text-sm font-semibold text-[#6c7fd8] hover:bg-gray-50\">
            Show More
        </button>
    ";
        }
        // line 43
        yield "
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const btn = document.getElementById('toggleCategories');

    if (!btn) return;

    const hiddenItems = document.querySelectorAll('.child-item.hidden');
    let expanded = false;

    btn.addEventListener('click', function () {

        if (!expanded) {
            hiddenItems.forEach(item => item.classList.remove('hidden'));
            btn.textContent = 'Show Less';
        } else {
            document.querySelectorAll('.child-item').forEach((item, index) => {
                if (index >= 6) {
                    item.classList.add('hidden');
                }
            });
            btn.textContent = 'Show More';
        }

        expanded = !expanded;
    });
});
</script>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "extension/blueberry/catalog/view/template/module/category.twig";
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
        return array (  150 => 43,  143 => 38,  141 => 37,  138 => 36,  132 => 35,  128 => 33,  125 => 32,  117 => 29,  111 => 26,  105 => 24,  99 => 21,  93 => 19,  91 => 18,  85 => 17,  82 => 16,  79 => 15,  74 => 14,  72 => 13,  66 => 10,  61 => 8,  58 => 7,  55 => 6,  51 => 5,  48 => 4,  46 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<div class=\"rounded-lg border border-gray-200 overflow-hidden\">

    {% set count = 0 %}

    {% for category in categories %}
        {% if category.category_id == category_id %}

            <a href=\"{{ category.href }}\"
               class=\"block px-4 py-3 text-sm font-medium text-white bg-blue-600 border-b border-gray-200\">
                {{ category.name }}
            </a>

            {% if category.children %}
                {% for child in category.children %}
                    {% set count = count + 1 %}

                    <div class=\"child-item {% if count > 6 %}hidden{% endif %}\">
                        {% if child.category_id == child_id %}
                            <a href=\"{{ child.href }}\"
                               class=\"block pl-8 pr-4 py-3 text-sm text-white bg-blue-500 border-b border-gray-200\">
                                - {{ child.name }}
                            </a>
                        {% else %}
                            <a href=\"{{ child.href }}\"
                               class=\"block pl-8 pr-4 py-3 text-sm text-gray-700 hover:bg-gray-50 border-b border-gray-200 transition\">
                                - {{ child.name }}
                            </a>
                        {% endif %}
                    </div>

                {% endfor %}
            {% endif %}

        {% endif %}
    {% endfor %}

    {% if count > 8 %}
        <button id=\"toggleCategories\"
                class=\"w-full py-3 text-sm font-semibold text-[#6c7fd8] hover:bg-gray-50\">
            Show More
        </button>
    {% endif %}

</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const btn = document.getElementById('toggleCategories');

    if (!btn) return;

    const hiddenItems = document.querySelectorAll('.child-item.hidden');
    let expanded = false;

    btn.addEventListener('click', function () {

        if (!expanded) {
            hiddenItems.forEach(item => item.classList.remove('hidden'));
            btn.textContent = 'Show Less';
        } else {
            document.querySelectorAll('.child-item').forEach((item, index) => {
                if (index >= 6) {
                    item.classList.add('hidden');
                }
            });
            btn.textContent = 'Show More';
        }

        expanded = !expanded;
    });
});
</script>", "extension/blueberry/catalog/view/template/module/category.twig", "D:\\XAMPP\\htdocs\\final-demo\\extension\\blueberry\\catalog\\view\\template\\module\\category.twig");
    }
}
