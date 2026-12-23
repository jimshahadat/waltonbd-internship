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

/* extension/waltonbd_eta/catalog/view/template/module/eta_history_tab.twig */
class __TwigTemplate_17cfd44dd6a13f1de12ee64dd3054f9a extends Template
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
        // line 3
        yield "<div id=\"eta-history\" class=\"tab-content hidden\">

  ";
        // line 6
        yield "  ";
        if (($context["box_html"] ?? null)) {
            // line 7
            yield "    ";
            yield ($context["box_html"] ?? null);
            yield "
    <hr class=\"my-4\"/>
  ";
        }
        // line 10
        yield "
  <div class=\"overflow-x-auto\">
    <table class=\"w-full border-collapse text-[13px] text-[#686e7d]\">
      <thead>
        <tr class=\"bg-[#f7f8ff] text-[#3d4750]\">
          <th class=\"border border-[#e5e7eb] px-3 py-2 text-center\">";
        // line 15
        yield ($context["column_sl"] ?? null);
        yield "</th>
          <th class=\"border border-[#e5e7eb] px-3 py-2 text-left\">";
        // line 16
        yield ($context["group_activities"] ?? null);
        yield "</th>
          <th class=\"border border-[#e5e7eb] px-3 py-2 text-left\">";
        // line 17
        yield ($context["group_mode_parts"] ?? null);
        yield "</th>
          <th class=\"border border-[#e5e7eb] px-3 py-2 text-left\">";
        // line 18
        yield ($context["group_desc_notes"] ?? null);
        yield "</th>
          <th class=\"border border-[#e5e7eb] px-3 py-2 text-left\">";
        // line 19
        yield ($context["group_sample_price"] ?? null);
        yield "</th>
          <th class=\"border border-[#e5e7eb] px-3 py-2 text-left\">";
        // line 20
        yield ($context["group_eta_details"] ?? null);
        yield "</th>
        </tr>
      </thead>
      <tbody>
        ";
        // line 24
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["histories"] ?? null));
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
        foreach ($context['_seq'] as $context["_key"] => $context["h"]) {
            // line 25
            yield "          <tr class=\"align-top\">
            <td class=\"border border-[#e5e7eb] px-3 py-2 text-center\">";
            // line 26
            yield CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, false, 26);
            yield "</td>

            <td class=\"border border-[#e5e7eb] px-3 py-2\">
              <p><span class=\"font-semibold text-[#3d4750]\">";
            // line 29
            yield ($context["row_model_mgr"] ?? null);
            yield ":</span> ";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["h"], "model_manager", [], "any", false, false, false, 29);
            yield "</p>
              <p><span class=\"font-semibold text-[#3d4750]\">";
            // line 30
            yield ($context["row_informed_by"] ?? null);
            yield ":</span> ";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["h"], "inform_by", [], "any", false, false, false, 30);
            yield "</p>
              <p><span class=\"font-semibold text-[#3d4750]\">";
            // line 31
            yield ($context["row_proposed_by"] ?? null);
            yield ":</span> ";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["h"], "proposed_by", [], "any", false, false, false, 31);
            yield "</p>
            </td>

            <td class=\"border border-[#e5e7eb] px-3 py-2\">
              <p><span class=\"font-semibold text-[#1a7f37]\">";
            // line 35
            yield ($context["row_mode"] ?? null);
            yield ":</span> ";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["h"], "eta_mode", [], "any", false, false, false, 35);
            yield "</p>
              <p><span class=\"font-semibold text-[#3d4750]\">";
            // line 36
            yield ($context["row_manufacturing"] ?? null);
            yield ":</span> ";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["h"], "eta_manufacturing_parts", [], "any", false, false, false, 36);
            yield "</p>
              <p><span class=\"font-semibold text-[#3d4750]\">";
            // line 37
            yield ($context["row_import_parts"] ?? null);
            yield ":</span> ";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["h"], "eta_import_parts", [], "any", false, false, false, 37);
            yield "</p>
              <p><span class=\"font-semibold text-[#3d4750]\">";
            // line 38
            yield ($context["row_local_parts"] ?? null);
            yield ":</span> ";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["h"], "eta_local_parts", [], "any", false, false, false, 38);
            yield "</p>
            </td>

            <td class=\"border border-[#e5e7eb] px-3 py-2\">
              <p><span class=\"font-semibold text-[#3d4750]\">";
            // line 42
            yield ($context["row_description"] ?? null);
            yield ":</span> ";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["h"], "eta_description", [], "any", false, false, false, 42);
            yield "</p>
              <p><span class=\"font-semibold text-[#3d4750]\">";
            // line 43
            yield ($context["row_notes"] ?? null);
            yield ":</span> ";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["h"], "eta_additional_note", [], "any", false, false, false, 43);
            yield "</p>
              <p><span class=\"font-semibold text-[#3d4750]\">";
            // line 44
            yield ($context["row_reason"] ?? null);
            yield ":</span> ";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["h"], "reason", [], "any", false, false, false, 44);
            yield "</p>
            </td>

            <td class=\"border border-[#e5e7eb] px-3 py-2\">
              <p><span class=\"font-semibold text-[#3d4750]\">";
            // line 48
            yield ($context["row_sample"] ?? null);
            yield ":</span> ";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["h"], "eta_reference_sample", [], "any", false, false, false, 48);
            yield "</p>
              <p><span class=\"font-semibold text-[#3d4750]\">";
            // line 49
            yield ($context["row_price_range"] ?? null);
            yield ":</span> ";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["h"], "eta_price_range", [], "any", false, false, false, 49);
            yield "</p>
            </td>

            <td class=\"border border-[#e5e7eb] px-3 py-2\">
              <p><span class=\"font-semibold text-[#c62828]\">";
            // line 53
            yield ($context["row_eta_date"] ?? null);
            yield ":</span> ";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["h"], "eta_date_format", [], "any", false, false, false, 53);
            yield "</p>
              <p><span class=\"font-semibold text-[#3d4750]\">";
            // line 54
            yield ($context["row_eta_status"] ?? null);
            yield ":</span> ";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["h"], "eta_status", [], "any", false, false, false, 54);
            yield "</p>
              <p class=\"mt-[4px]\"><span class=\"font-semibold text-[#3d4750]\">";
            // line 55
            yield ($context["row_last_update"] ?? null);
            yield ":</span> ";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["h"], "updated_by", [], "any", false, false, false, 55);
            yield "</p>
              <p class=\"text-[#1a7f37]\">";
            // line 56
            yield CoreExtension::getAttribute($this->env, $this->source, $context["h"], "created_at_format", [], "any", false, false, false, 56);
            yield "</p>
            </td>
          </tr>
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
        unset($context['_seq'], $context['_key'], $context['h'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 60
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
        return "extension/waltonbd_eta/catalog/view/template/module/eta_history_tab.twig";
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
        return array (  236 => 60,  218 => 56,  212 => 55,  206 => 54,  200 => 53,  191 => 49,  185 => 48,  176 => 44,  170 => 43,  164 => 42,  155 => 38,  149 => 37,  143 => 36,  137 => 35,  128 => 31,  122 => 30,  116 => 29,  110 => 26,  107 => 25,  90 => 24,  83 => 20,  79 => 19,  75 => 18,  71 => 17,  67 => 16,  63 => 15,  56 => 10,  49 => 7,  46 => 6,  42 => 3,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{# ETA History tab pane - injected as first child of the tab-contents wrapper.
   Hidden by default; blueberry custom.js toggles it via data-tab=\"eta-history\". #}
<div id=\"eta-history\" class=\"tab-content hidden\">

  {# Latest ETA info (was in the right-column box; now shown first in this tab) #}
  {% if box_html %}
    {{ box_html|raw }}
    <hr class=\"my-4\"/>
  {% endif %}

  <div class=\"overflow-x-auto\">
    <table class=\"w-full border-collapse text-[13px] text-[#686e7d]\">
      <thead>
        <tr class=\"bg-[#f7f8ff] text-[#3d4750]\">
          <th class=\"border border-[#e5e7eb] px-3 py-2 text-center\">{{ column_sl }}</th>
          <th class=\"border border-[#e5e7eb] px-3 py-2 text-left\">{{ group_activities }}</th>
          <th class=\"border border-[#e5e7eb] px-3 py-2 text-left\">{{ group_mode_parts }}</th>
          <th class=\"border border-[#e5e7eb] px-3 py-2 text-left\">{{ group_desc_notes }}</th>
          <th class=\"border border-[#e5e7eb] px-3 py-2 text-left\">{{ group_sample_price }}</th>
          <th class=\"border border-[#e5e7eb] px-3 py-2 text-left\">{{ group_eta_details }}</th>
        </tr>
      </thead>
      <tbody>
        {% for h in histories %}
          <tr class=\"align-top\">
            <td class=\"border border-[#e5e7eb] px-3 py-2 text-center\">{{ loop.index }}</td>

            <td class=\"border border-[#e5e7eb] px-3 py-2\">
              <p><span class=\"font-semibold text-[#3d4750]\">{{ row_model_mgr }}:</span> {{ h.model_manager }}</p>
              <p><span class=\"font-semibold text-[#3d4750]\">{{ row_informed_by }}:</span> {{ h.inform_by }}</p>
              <p><span class=\"font-semibold text-[#3d4750]\">{{ row_proposed_by }}:</span> {{ h.proposed_by }}</p>
            </td>

            <td class=\"border border-[#e5e7eb] px-3 py-2\">
              <p><span class=\"font-semibold text-[#1a7f37]\">{{ row_mode }}:</span> {{ h.eta_mode }}</p>
              <p><span class=\"font-semibold text-[#3d4750]\">{{ row_manufacturing }}:</span> {{ h.eta_manufacturing_parts }}</p>
              <p><span class=\"font-semibold text-[#3d4750]\">{{ row_import_parts }}:</span> {{ h.eta_import_parts }}</p>
              <p><span class=\"font-semibold text-[#3d4750]\">{{ row_local_parts }}:</span> {{ h.eta_local_parts }}</p>
            </td>

            <td class=\"border border-[#e5e7eb] px-3 py-2\">
              <p><span class=\"font-semibold text-[#3d4750]\">{{ row_description }}:</span> {{ h.eta_description }}</p>
              <p><span class=\"font-semibold text-[#3d4750]\">{{ row_notes }}:</span> {{ h.eta_additional_note }}</p>
              <p><span class=\"font-semibold text-[#3d4750]\">{{ row_reason }}:</span> {{ h.reason }}</p>
            </td>

            <td class=\"border border-[#e5e7eb] px-3 py-2\">
              <p><span class=\"font-semibold text-[#3d4750]\">{{ row_sample }}:</span> {{ h.eta_reference_sample }}</p>
              <p><span class=\"font-semibold text-[#3d4750]\">{{ row_price_range }}:</span> {{ h.eta_price_range }}</p>
            </td>

            <td class=\"border border-[#e5e7eb] px-3 py-2\">
              <p><span class=\"font-semibold text-[#c62828]\">{{ row_eta_date }}:</span> {{ h.eta_date_format }}</p>
              <p><span class=\"font-semibold text-[#3d4750]\">{{ row_eta_status }}:</span> {{ h.eta_status }}</p>
              <p class=\"mt-[4px]\"><span class=\"font-semibold text-[#3d4750]\">{{ row_last_update }}:</span> {{ h.updated_by }}</p>
              <p class=\"text-[#1a7f37]\">{{ h.created_at_format }}</p>
            </td>
          </tr>
        {% endfor %}
      </tbody>
    </table>
  </div>
</div>
", "extension/waltonbd_eta/catalog/view/template/module/eta_history_tab.twig", "D:\\XAMPP\\htdocs\\final-demo\\extension\\waltonbd_eta\\catalog\\view\\template\\module\\eta_history_tab.twig");
    }
}
