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

/* extension/waltonbd_eta/admin/view/template/eta/milestone_tab.twig */
class __TwigTemplate_6ee1020549f204170a04b90c30ab52583b18a4811f968dac4bd72a8a2e99ae67 extends Template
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
        yield "<div id=\"tab-milestone\" class=\"tab-pane\"
     data-product-id=\"";
        // line 2
        yield ($context["product_id"] ?? null);
        yield "\"
     data-list-url=\"";
        // line 3
        yield ($context["milestone_list_url"] ?? null);
        yield "\"
     data-add-url=\"";
        // line 4
        yield ($context["milestone_add_url"] ?? null);
        yield "\">

  <div id=\"milestone-alert\" class=\"mb-3\"></div>

  <h4 class=\"mb-3\">Milestone Summary</h4>

  <div class=\"table-responsive mb-2\">
    <table class=\"table table-bordered table-hover\" id=\"milestone-table\">
      <thead>
        <tr>
          <td class=\"text-center\" style=\"width:50px;\">SL</td>
          <td>Task Name</td>
          <td style=\"width:130px;\">Duration (Days)</td>
          <td style=\"width:120px;\">Start</td>
          <td style=\"width:120px;\">Finish</td>
          <td>Remarks</td>
          <td style=\"width:180px;\">Added By</td>
        </tr>
      </thead>
      <tbody id=\"milestone-body\">
        <tr><td class=\"text-center\" colspan=\"7\"><i class=\"fa-solid fa-spinner fa-spin\"></i></td></tr>
      </tbody>
    </table>
  </div>

  <div id=\"milestone-pagination\" class=\"d-flex justify-content-between align-items-center mb-4\">
    <div id=\"milestone-page-info\" class=\"text-muted small\"></div>
    <div id=\"milestone-page-nav\"></div>
  </div>

  <fieldset>
    <legend>Add Milestone</legend>
    <div class=\"row\">
      <div class=\"col-md-6\">
        <div class=\"row mb-3 required\">
          <label class=\"col-sm-4 col-form-label\">Task Name</label>
          <div class=\"col-sm-8\">
            <input type=\"text\" id=\"ms-task-name\" class=\"form-control\" placeholder=\"Task Name\"/>
            <div class=\"ms-error text-danger small\" data-for=\"task_name\"></div>
          </div>
        </div>

        <div class=\"row mb-3\">
          <label class=\"col-sm-4 col-form-label\">Duration (Days)</label>
          <div class=\"col-sm-8\">
            <input type=\"text\" id=\"ms-duration\" class=\"form-control bg-light\" readonly placeholder=\"Auto-calculated\"/>
          </div>
        </div>
      </div>

      <div class=\"col-md-6\">
        <div class=\"row mb-3 required\">
          <label class=\"col-sm-4 col-form-label\">Start Date</label>
          <div class=\"col-sm-8\">
            <input type=\"date\" id=\"ms-start-date\" class=\"form-control\"/>
            <div class=\"ms-error text-danger small\" data-for=\"start_date\"></div>
          </div>
        </div>

        <div class=\"row mb-3 required\">
          <label class=\"col-sm-4 col-form-label\">Finish Date</label>
          <div class=\"col-sm-8\">
            <input type=\"date\" id=\"ms-finish-date\" class=\"form-control\"/>
            <div class=\"ms-error text-danger small\" data-for=\"finish_date\"></div>
          </div>
        </div>
      </div>
    </div>

    <div class=\"row mb-3\">
      <label class=\"col-sm-2 col-form-label\">Remarks</label>
      <div class=\"col-sm-10\">
        <textarea id=\"ms-remarks\" rows=\"2\" class=\"form-control\" placeholder=\"Optional remarks\"></textarea>
      </div>
    </div>

    <div class=\"text-end\">
      <button type=\"button\" id=\"ms-add-btn\" class=\"btn btn-primary\">
        <i class=\"fa-solid fa-plus\"></i> Add Milestone
      </button>
    </div>
  </fieldset>
</div>

<script type=\"text/javascript\">
(function () {
    var pane = document.getElementById('tab-milestone');
    if (!pane || pane.dataset.msBound === '1') { return; }
    pane.dataset.msBound = '1';

    var listUrl    = pane.dataset.listUrl;
    var addUrl     = pane.dataset.addUrl;
    var productId  = pane.dataset.productId;
    var PAGE_SIZE  = 10;
    var allRows    = [];
    var currentPage = 1;

    var startEl  = document.getElementById('ms-start-date');
    var finishEl = document.getElementById('ms-finish-date');
    var durEl    = document.getElementById('ms-duration');

    function calcDuration() {
        var s = startEl.value;
        var f = finishEl.value;
        if (s && f && f >= s) {
            var diff = (new Date(f) - new Date(s)) / 86400000;
            durEl.value = Math.round(diff) + ' Days';
        } else {
            durEl.value = '';
        }
    }

    startEl.addEventListener('change', calcDuration);
    finishEl.addEventListener('change', calcDuration);

    function esc(s) {
        return (s === null || s === undefined) ? '' : String(s)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }

    function clearErrors() {
        pane.querySelectorAll('.ms-error').forEach(function (el) { el.textContent = ''; });
    }

    /* Broadcast last finish date to the ETA History tab so eta-date stays in sync. */
    function broadcastFinishDate(dateStr) {
        var etaDateEl = document.getElementById('eta-date');
        if (etaDateEl) {
            etaDateEl.value    = dateStr || '';
            etaDateEl.disabled = !!dateStr;
        }
    }

    function renderPage(page) {
        currentPage = page;
        var total  = allRows.length;
        var pages  = Math.ceil(total / PAGE_SIZE) || 1;
        var start  = (page - 1) * PAGE_SIZE;
        var slice  = allRows.slice(start, start + PAGE_SIZE);
        var body   = document.getElementById('milestone-body');

        if (!slice.length) {
            body.innerHTML = '<tr><td class=\"text-center\" colspan=\"7\">-</td></tr>';
        } else {
            var rows = '';
            slice.forEach(function (v, i) {
                var upd = ((v.firstname || '') + ' ' + (v.lastname || '')).trim();
                rows += '<tr>'
                    + '<td class=\"text-center\">' + (start + i + 1) + '</td>'
                    + '<td>' + esc(v.task_name) + '</td>'
                    + '<td class=\"text-center\">' + esc(v.duration) + '</td>'
                    + '<td>' + esc(v.start_date_format) + '</td>'
                    + '<td>' + esc(v.finish_date_format) + '</td>'
                    + '<td>' + esc(v.remarks) + '</td>'
                    + '<td>' + esc(upd) + '<br><small>' + esc(v.created_at_format) + '</small></td>'
                    + '</tr>';
            });
            body.innerHTML = rows;
        }

        var from = total ? start + 1 : 0;
        var to   = Math.min(start + PAGE_SIZE, total);
        document.getElementById('milestone-page-info').textContent =
            'Showing ' + from + ' to ' + to + ' of ' + total + ' (' + pages + ' Page' + (pages !== 1 ? 's' : '') + ')';

        var nav = '';
        if (pages > 1) {
            nav += '<ul class=\"pagination pagination-sm mb-0\">';
            nav += '<li class=\"page-item' + (page <= 1 ? ' disabled' : '') + '\"><a class=\"page-link\" href=\"#\" data-p=\"' + (page - 1) + '\">&laquo;</a></li>';
            for (var p = 1; p <= pages; p++) {
                nav += '<li class=\"page-item' + (p === page ? ' active' : '') + '\"><a class=\"page-link\" href=\"#\" data-p=\"' + p + '\">' + p + '</a></li>';
            }
            nav += '<li class=\"page-item' + (page >= pages ? ' disabled' : '') + '\"><a class=\"page-link\" href=\"#\" data-p=\"' + (page + 1) + '\">&raquo;</a></li>';
            nav += '</ul>';
        }
        document.getElementById('milestone-page-nav').innerHTML = nav;
    }

    document.getElementById('milestone-pagination').addEventListener('click', function (e) {
        var a = e.target.closest('a[data-p]');
        if (!a) return;
        e.preventDefault();
        var p     = parseInt(a.dataset.p, 10);
        var pages = Math.ceil(allRows.length / PAGE_SIZE) || 1;
        if (p >= 1 && p <= pages) { renderPage(p); }
    });

    function showAlert(type, msg) {
        document.getElementById('milestone-alert').innerHTML =
            '<div class=\"alert alert-' + type + ' d-flex justify-content-between align-items-start\">'
            + '<span><i class=\"fa-solid fa-circle-info me-2\"></i>' + esc(msg) + '</span>'
            + '<button type=\"button\" class=\"btn-close ms-3 flex-shrink-0\" data-bs-dismiss=\"alert\"></button>'
            + '</div>';
    }

    function loadMilestones() {
        fetch(listUrl + '&product_id=' + encodeURIComponent(productId), {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function (r) { return r.json(); })
        .then(function (json) {
            allRows = json.milestones || [];
            renderPage(1);
            broadcastFinishDate(json.last_finish_date || '');
        })
        .catch(function () {});
    }

    document.getElementById('ms-add-btn').addEventListener('click', function () {
        clearErrors();
        var body = new FormData();
        body.append('product_id',  productId);
        body.append('task_name',   document.getElementById('ms-task-name').value);
        body.append('start_date',  startEl.value);
        body.append('finish_date', finishEl.value);
        body.append('remarks',     document.getElementById('ms-remarks').value);

        fetch(addUrl, { method: 'POST', body: body, headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(function (r) { return r.json(); })
        .then(function (json) {
            if (json.error) {
                Object.keys(json.error).forEach(function (key) {
                    if (key === 'warning') { showAlert('danger', json.error[key]); return; }
                    var box = pane.querySelector('.ms-error[data-for=\"' + key + '\"]');
                    if (box) { box.textContent = json.error[key]; }
                });
                return;
            }
            if (json.success) {
                showAlert('success', json.success);
                allRows = json.milestones || [];
                renderPage(Math.ceil(allRows.length / PAGE_SIZE) || 1);
                broadcastFinishDate(json.last_finish_date || '');
                document.getElementById('ms-task-name').value  = '';
                document.getElementById('ms-remarks').value    = '';
                startEl.value  = '';
                finishEl.value = '';
                durEl.value    = '';
            }
        })
        .catch(function () {});
    });

    loadMilestones();
})();
</script>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "extension/waltonbd_eta/admin/view/template/eta/milestone_tab.twig";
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
        return array (  53 => 4,  49 => 3,  45 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<div id=\"tab-milestone\" class=\"tab-pane\"
     data-product-id=\"{{ product_id }}\"
     data-list-url=\"{{ milestone_list_url }}\"
     data-add-url=\"{{ milestone_add_url }}\">

  <div id=\"milestone-alert\" class=\"mb-3\"></div>

  <h4 class=\"mb-3\">Milestone Summary</h4>

  <div class=\"table-responsive mb-2\">
    <table class=\"table table-bordered table-hover\" id=\"milestone-table\">
      <thead>
        <tr>
          <td class=\"text-center\" style=\"width:50px;\">SL</td>
          <td>Task Name</td>
          <td style=\"width:130px;\">Duration (Days)</td>
          <td style=\"width:120px;\">Start</td>
          <td style=\"width:120px;\">Finish</td>
          <td>Remarks</td>
          <td style=\"width:180px;\">Added By</td>
        </tr>
      </thead>
      <tbody id=\"milestone-body\">
        <tr><td class=\"text-center\" colspan=\"7\"><i class=\"fa-solid fa-spinner fa-spin\"></i></td></tr>
      </tbody>
    </table>
  </div>

  <div id=\"milestone-pagination\" class=\"d-flex justify-content-between align-items-center mb-4\">
    <div id=\"milestone-page-info\" class=\"text-muted small\"></div>
    <div id=\"milestone-page-nav\"></div>
  </div>

  <fieldset>
    <legend>Add Milestone</legend>
    <div class=\"row\">
      <div class=\"col-md-6\">
        <div class=\"row mb-3 required\">
          <label class=\"col-sm-4 col-form-label\">Task Name</label>
          <div class=\"col-sm-8\">
            <input type=\"text\" id=\"ms-task-name\" class=\"form-control\" placeholder=\"Task Name\"/>
            <div class=\"ms-error text-danger small\" data-for=\"task_name\"></div>
          </div>
        </div>

        <div class=\"row mb-3\">
          <label class=\"col-sm-4 col-form-label\">Duration (Days)</label>
          <div class=\"col-sm-8\">
            <input type=\"text\" id=\"ms-duration\" class=\"form-control bg-light\" readonly placeholder=\"Auto-calculated\"/>
          </div>
        </div>
      </div>

      <div class=\"col-md-6\">
        <div class=\"row mb-3 required\">
          <label class=\"col-sm-4 col-form-label\">Start Date</label>
          <div class=\"col-sm-8\">
            <input type=\"date\" id=\"ms-start-date\" class=\"form-control\"/>
            <div class=\"ms-error text-danger small\" data-for=\"start_date\"></div>
          </div>
        </div>

        <div class=\"row mb-3 required\">
          <label class=\"col-sm-4 col-form-label\">Finish Date</label>
          <div class=\"col-sm-8\">
            <input type=\"date\" id=\"ms-finish-date\" class=\"form-control\"/>
            <div class=\"ms-error text-danger small\" data-for=\"finish_date\"></div>
          </div>
        </div>
      </div>
    </div>

    <div class=\"row mb-3\">
      <label class=\"col-sm-2 col-form-label\">Remarks</label>
      <div class=\"col-sm-10\">
        <textarea id=\"ms-remarks\" rows=\"2\" class=\"form-control\" placeholder=\"Optional remarks\"></textarea>
      </div>
    </div>

    <div class=\"text-end\">
      <button type=\"button\" id=\"ms-add-btn\" class=\"btn btn-primary\">
        <i class=\"fa-solid fa-plus\"></i> Add Milestone
      </button>
    </div>
  </fieldset>
</div>

<script type=\"text/javascript\">
(function () {
    var pane = document.getElementById('tab-milestone');
    if (!pane || pane.dataset.msBound === '1') { return; }
    pane.dataset.msBound = '1';

    var listUrl    = pane.dataset.listUrl;
    var addUrl     = pane.dataset.addUrl;
    var productId  = pane.dataset.productId;
    var PAGE_SIZE  = 10;
    var allRows    = [];
    var currentPage = 1;

    var startEl  = document.getElementById('ms-start-date');
    var finishEl = document.getElementById('ms-finish-date');
    var durEl    = document.getElementById('ms-duration');

    function calcDuration() {
        var s = startEl.value;
        var f = finishEl.value;
        if (s && f && f >= s) {
            var diff = (new Date(f) - new Date(s)) / 86400000;
            durEl.value = Math.round(diff) + ' Days';
        } else {
            durEl.value = '';
        }
    }

    startEl.addEventListener('change', calcDuration);
    finishEl.addEventListener('change', calcDuration);

    function esc(s) {
        return (s === null || s === undefined) ? '' : String(s)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }

    function clearErrors() {
        pane.querySelectorAll('.ms-error').forEach(function (el) { el.textContent = ''; });
    }

    /* Broadcast last finish date to the ETA History tab so eta-date stays in sync. */
    function broadcastFinishDate(dateStr) {
        var etaDateEl = document.getElementById('eta-date');
        if (etaDateEl) {
            etaDateEl.value    = dateStr || '';
            etaDateEl.disabled = !!dateStr;
        }
    }

    function renderPage(page) {
        currentPage = page;
        var total  = allRows.length;
        var pages  = Math.ceil(total / PAGE_SIZE) || 1;
        var start  = (page - 1) * PAGE_SIZE;
        var slice  = allRows.slice(start, start + PAGE_SIZE);
        var body   = document.getElementById('milestone-body');

        if (!slice.length) {
            body.innerHTML = '<tr><td class=\"text-center\" colspan=\"7\">-</td></tr>';
        } else {
            var rows = '';
            slice.forEach(function (v, i) {
                var upd = ((v.firstname || '') + ' ' + (v.lastname || '')).trim();
                rows += '<tr>'
                    + '<td class=\"text-center\">' + (start + i + 1) + '</td>'
                    + '<td>' + esc(v.task_name) + '</td>'
                    + '<td class=\"text-center\">' + esc(v.duration) + '</td>'
                    + '<td>' + esc(v.start_date_format) + '</td>'
                    + '<td>' + esc(v.finish_date_format) + '</td>'
                    + '<td>' + esc(v.remarks) + '</td>'
                    + '<td>' + esc(upd) + '<br><small>' + esc(v.created_at_format) + '</small></td>'
                    + '</tr>';
            });
            body.innerHTML = rows;
        }

        var from = total ? start + 1 : 0;
        var to   = Math.min(start + PAGE_SIZE, total);
        document.getElementById('milestone-page-info').textContent =
            'Showing ' + from + ' to ' + to + ' of ' + total + ' (' + pages + ' Page' + (pages !== 1 ? 's' : '') + ')';

        var nav = '';
        if (pages > 1) {
            nav += '<ul class=\"pagination pagination-sm mb-0\">';
            nav += '<li class=\"page-item' + (page <= 1 ? ' disabled' : '') + '\"><a class=\"page-link\" href=\"#\" data-p=\"' + (page - 1) + '\">&laquo;</a></li>';
            for (var p = 1; p <= pages; p++) {
                nav += '<li class=\"page-item' + (p === page ? ' active' : '') + '\"><a class=\"page-link\" href=\"#\" data-p=\"' + p + '\">' + p + '</a></li>';
            }
            nav += '<li class=\"page-item' + (page >= pages ? ' disabled' : '') + '\"><a class=\"page-link\" href=\"#\" data-p=\"' + (page + 1) + '\">&raquo;</a></li>';
            nav += '</ul>';
        }
        document.getElementById('milestone-page-nav').innerHTML = nav;
    }

    document.getElementById('milestone-pagination').addEventListener('click', function (e) {
        var a = e.target.closest('a[data-p]');
        if (!a) return;
        e.preventDefault();
        var p     = parseInt(a.dataset.p, 10);
        var pages = Math.ceil(allRows.length / PAGE_SIZE) || 1;
        if (p >= 1 && p <= pages) { renderPage(p); }
    });

    function showAlert(type, msg) {
        document.getElementById('milestone-alert').innerHTML =
            '<div class=\"alert alert-' + type + ' d-flex justify-content-between align-items-start\">'
            + '<span><i class=\"fa-solid fa-circle-info me-2\"></i>' + esc(msg) + '</span>'
            + '<button type=\"button\" class=\"btn-close ms-3 flex-shrink-0\" data-bs-dismiss=\"alert\"></button>'
            + '</div>';
    }

    function loadMilestones() {
        fetch(listUrl + '&product_id=' + encodeURIComponent(productId), {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function (r) { return r.json(); })
        .then(function (json) {
            allRows = json.milestones || [];
            renderPage(1);
            broadcastFinishDate(json.last_finish_date || '');
        })
        .catch(function () {});
    }

    document.getElementById('ms-add-btn').addEventListener('click', function () {
        clearErrors();
        var body = new FormData();
        body.append('product_id',  productId);
        body.append('task_name',   document.getElementById('ms-task-name').value);
        body.append('start_date',  startEl.value);
        body.append('finish_date', finishEl.value);
        body.append('remarks',     document.getElementById('ms-remarks').value);

        fetch(addUrl, { method: 'POST', body: body, headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(function (r) { return r.json(); })
        .then(function (json) {
            if (json.error) {
                Object.keys(json.error).forEach(function (key) {
                    if (key === 'warning') { showAlert('danger', json.error[key]); return; }
                    var box = pane.querySelector('.ms-error[data-for=\"' + key + '\"]');
                    if (box) { box.textContent = json.error[key]; }
                });
                return;
            }
            if (json.success) {
                showAlert('success', json.success);
                allRows = json.milestones || [];
                renderPage(Math.ceil(allRows.length / PAGE_SIZE) || 1);
                broadcastFinishDate(json.last_finish_date || '');
                document.getElementById('ms-task-name').value  = '';
                document.getElementById('ms-remarks').value    = '';
                startEl.value  = '';
                finishEl.value = '';
                durEl.value    = '';
            }
        })
        .catch(function () {});
    });

    loadMilestones();
})();
</script>
", "extension/waltonbd_eta/admin/view/template/eta/milestone_tab.twig", "C:\\xampp\\htdocs\\final-demo\\extension\\waltonbd_eta\\admin\\view\\template\\eta\\milestone_tab.twig");
    }
}
