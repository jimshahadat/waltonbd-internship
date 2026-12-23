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

/* extension/waltonbd_eta/catalog/view/template/module/milestone_tab.twig */
class __TwigTemplate_59d6335175b74927b1af8355d1a40973 extends Template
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
        // line 2
        yield "<div id=\"milestone\" class=\"tab-content hidden\">
  <div class=\"overflow-x-auto\">
    <table class=\"w-full border-collapse text-[13px] text-[#686e7d]\">
      <thead>
        <tr class=\"bg-[#f7f8ff] text-[#3d4750]\">
          <th class=\"border border-[#e5e7eb] px-3 py-2 text-center\" style=\"width:50px;\">SL</th>
          <th class=\"border border-[#e5e7eb] px-3 py-2 text-left\">Task Name</th>
          <th class=\"border border-[#e5e7eb] px-3 py-2 text-center\" style=\"width:120px;\">Duration (Days)</th>
          <th class=\"border border-[#e5e7eb] px-3 py-2 text-left\" style=\"width:110px;\">Start</th>
          <th class=\"border border-[#e5e7eb] px-3 py-2 text-left\" style=\"width:110px;\">Finish</th>
          <th class=\"border border-[#e5e7eb] px-3 py-2 text-left\">Remarks</th>
        </tr>
      </thead>
      <tbody>
        ";
        // line 16
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["milestones"] ?? null));
        $context['_iterated'] = false;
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
        foreach ($context['_seq'] as $context["_key"] => $context["m"]) {
            // line 17
            yield "          <tr class=\"align-top\">
            <td class=\"border border-[#e5e7eb] px-3 py-2 text-center\">";
            // line 18
            yield CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, false, 18);
            yield "</td>
            <td class=\"border border-[#e5e7eb] px-3 py-2\">";
            // line 19
            yield CoreExtension::getAttribute($this->env, $this->source, $context["m"], "task_name", [], "any", false, false, false, 19);
            yield "</td>
            <td class=\"border border-[#e5e7eb] px-3 py-2 text-center\">";
            // line 20
            yield CoreExtension::getAttribute($this->env, $this->source, $context["m"], "duration", [], "any", false, false, false, 20);
            yield "</td>
            <td class=\"border border-[#e5e7eb] px-3 py-2\">";
            // line 21
            yield CoreExtension::getAttribute($this->env, $this->source, $context["m"], "start_date_format", [], "any", false, false, false, 21);
            yield "</td>
            <td class=\"border border-[#e5e7eb] px-3 py-2\">";
            // line 22
            yield CoreExtension::getAttribute($this->env, $this->source, $context["m"], "finish_date_format", [], "any", false, false, false, 22);
            yield "</td>
            <td class=\"border border-[#e5e7eb] px-3 py-2\">";
            // line 23
            yield CoreExtension::getAttribute($this->env, $this->source, $context["m"], "remarks", [], "any", false, false, false, 23);
            yield "</td>
          </tr>
        ";
            $context['_iterated'] = true;
            ++$context['loop']['index0'];
            ++$context['loop']['index'];
            $context['loop']['first'] = false;
            if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                --$context['loop']['revindex0'];
                --$context['loop']['revindex'];
                $context['loop']['last'] = 0 === $context['loop']['revindex0'];
            }
        }
        if (!$context['_iterated']) {
            // line 26
            yield "          <tr>
            <td class=\"border border-[#e5e7eb] px-3 py-2 text-center\" colspan=\"6\">No milestone data available.</td>
          </tr>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['m'], $context['_parent'], $context['_iterated'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 30
        yield "      </tbody>
    </table>
  </div>
</div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "extension/waltonbd_eta/catalog/view/template/module/milestone_tab.twig";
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
        return array (  124 => 30,  115 => 26,  99 => 23,  95 => 22,  91 => 21,  87 => 20,  83 => 19,  79 => 18,  76 => 17,  58 => 16,  42 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{# Milestone tab pane - injected into the storefront product page tab-contents wrapper. #}
<div id=\"milestone\" class=\"tab-content hidden\">
  <div class=\"overflow-x-auto\">
    <table class=\"w-full border-collapse text-[13px] text-[#686e7d]\">
      <thead>
        <tr class=\"bg-[#f7f8ff] text-[#3d4750]\">
          <th class=\"border border-[#e5e7eb] px-3 py-2 text-center\" style=\"width:50px;\">SL</th>
          <th class=\"border border-[#e5e7eb] px-3 py-2 text-left\">Task Name</th>
          <th class=\"border border-[#e5e7eb] px-3 py-2 text-center\" style=\"width:120px;\">Duration (Days)</th>
          <th class=\"border border-[#e5e7eb] px-3 py-2 text-left\" style=\"width:110px;\">Start</th>
          <th class=\"border border-[#e5e7eb] px-3 py-2 text-left\" style=\"width:110px;\">Finish</th>
          <th class=\"border border-[#e5e7eb] px-3 py-2 text-left\">Remarks</th>
        </tr>
      </thead>
      <tbody>
        {% for m in milestones %}
          <tr class=\"align-top\">
            <td class=\"border border-[#e5e7eb] px-3 py-2 text-center\">{{ loop.index }}</td>
            <td class=\"border border-[#e5e7eb] px-3 py-2\">{{ m.task_name }}</td>
            <td class=\"border border-[#e5e7eb] px-3 py-2 text-center\">{{ m.duration }}</td>
            <td class=\"border border-[#e5e7eb] px-3 py-2\">{{ m.start_date_format }}</td>
            <td class=\"border border-[#e5e7eb] px-3 py-2\">{{ m.finish_date_format }}</td>
            <td class=\"border border-[#e5e7eb] px-3 py-2\">{{ m.remarks }}</td>
          </tr>
        {% else %}
          <tr>
            <td class=\"border border-[#e5e7eb] px-3 py-2 text-center\" colspan=\"6\">No milestone data available.</td>
          </tr>
        {% endfor %}
      </tbody>
    </table>
  </div>
</div>
", "extension/waltonbd_eta/catalog/view/template/module/milestone_tab.twig", "D:\\XAMPP\\htdocs\\final-demo\\extension\\waltonbd_eta\\catalog\\view\\template\\module\\milestone_tab.twig");
    }
}
