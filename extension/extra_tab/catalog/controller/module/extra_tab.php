<?php

namespace Opencart\Catalog\Controller\Extension\ExtraTab\Module;

/**
 * Class ExtraTab
 *
 * @package Opencart\Catalog\Controller\Extension\ExtraTab\Module
 */
class ExtraTab extends \Opencart\System\Engine\Controller {
	/**
	 * Product
	 *
	 * Event: catalog/view/product/product/after
	 *
	 * Adds the extra tabs resolved for the product being viewed to the end of the
	 * product page tab bar, so the theme template needs no change.
	 *
	 * @param string               $route
	 * @param array<string, mixed> $data
	 * @param string               $output
	 *
	 * @return void
	 */
	public function product(string &$route, array &$data, string &$output): void {
		if (!$this->config->get('module_extra_tab_status')) {
			return;
		}

		$product_id = (int)($this->request->get['product_id'] ?? 0);

		if (!$product_id) {
			return;
		}

		$tabs = $this->getTabs($product_id);

		if (!$tabs) {
			return;
		}

		$buttons = '';
		$panes   = '';

		foreach ($tabs as $tab) {
			$id = 'extra-tab-' . (int)$tab['extra_tab_id'];

			$buttons .= '<button data-tab="' . $id . '" class="tab-btn relative px-5 py-3 text-[16px] font-medium text-[#686e7d]">';
			$buttons .= $tab['name'];
			$buttons .= '<span class="tab-line"></span><span class="tab-arrow"></span></button>';

			$panes .= '<div id="' . $id . '" class="tab-content hidden">';
			$panes .= '<div class="bb-inner-tabs border border-[#eee] p-[8px] lg:p-[20px] rounded-[20px] overflow-x-auto">';
			$panes .= '<div class="extra-tab-content">' . $tab['content'] . '</div>';
			$panes .= '</div></div>';
		}

		// The tab bar holds nothing but buttons, so its first closing tag ends it.
		$section = strpos($output, 'id="productTabSection"');

		if ($section === false) {
			return;
		}

		$section_end = strpos($output, '>', $section);
		$nav_start   = $section_end !== false ? strpos($output, '<div', $section_end) : false;
		$nav_end     = $nav_start !== false ? strpos($output, '</div>', $nav_start) : false;

		if ($nav_end === false) {
			return;
		}

		// The tab contents wrapper follows the tab bar. Its end is found by
		// counting nested divs.
		$content_start = strpos($output, '<div', $nav_end);

		if ($content_start === false) {
			return;
		}

		$content_end = false;
		$depth       = 0;

		if (preg_match_all('#<div\b|</div>#i', $output, $matches, PREG_OFFSET_CAPTURE, $content_start)) {
			foreach ($matches[0] as $match) {
				$depth += strtolower($match[0]) === '</div>' ? -1 : 1;

				if ($depth === 0) {
					$content_end = $match[1];

					break;
				}
			}
		}

		if ($content_end === false) {
			return;
		}

		// The later position is changed first so the earlier offset stays valid.
		$output = substr_replace($output, $panes, $content_end, 0);
		$output = substr_replace($output, $buttons, $nav_end, 0);
	}

	/**
	 * Get Tabs
	 *
	 * Template tabs and the "User can modify" tabs that have content for this
	 * product, in sort order. A template tab picked on the product replaces every
	 * template tab coming from its categories; a "User can modify" tab is never
	 * shown while its content is empty.
	 *
	 * @param int $product_id
	 *
	 * @return array<int, array<string, mixed>>
	 */
	private function getTabs(int $product_id): array {
		$this->load->model('extension/extra_tab/module/extra_tab');

		$category_tabs = $this->model_extension_extra_tab_module_extra_tab->getCategoryTabs($product_id);
		$overrides     = $this->model_extension_extra_tab_module_extra_tab->getProductOverrides($product_id);

		$templates = $overrides ?: array_filter($category_tabs, fn(array $tab): bool => $tab['input_type'] === 'template');

		$results = [];

		foreach ($templates as $tab) {
			$content = $this->format((string)$tab['details']);

			if ($content !== '') {
				$results[(int)$tab['extra_tab_id']] = $tab + ['content' => $content];
			}
		}

		$user_tabs = array_filter($category_tabs, fn(array $tab): bool => $tab['input_type'] === 'user');

		if ($user_tabs) {
			$contents = $this->model_extension_extra_tab_module_extra_tab->getProductContents($product_id);
			$items    = $this->model_extension_extra_tab_module_extra_tab->getProductItems($product_id);

			foreach ($user_tabs as $tab) {
				$tab_id = (int)$tab['extra_tab_id'];

				$content = match ($tab['content_type']) {
					'youtube', 'manual' => $this->formatItems((string)$tab['details'], $tab['content_type'], $items[$tab_id] ?? []),
					'warranty'          => $this->formatWarranty((string)$tab['details'], $contents[$tab_id] ?? []),
					default             => $this->format((string)($contents[$tab_id]['content'] ?? ''))
				};

				if ($content !== '') {
					$results[$tab_id] = $tab + ['content' => $content];
				}
			}
		}

		usort($results, fn(array $a, array $b): int => [(int)$a['sort_order'], $a['name']] <=> [(int)$b['sort_order'], $b['name']]);

		return $results;
	}

	/**
	 * Format
	 *
	 * The editor content is stored HTML encoded by the framework request handler,
	 * so it is decoded before it is output. An empty result, including an editor
	 * left with nothing but an empty paragraph, comes back as an empty string.
	 *
	 * @param string $content
	 *
	 * @return string
	 */
	private function format(string $content): string {
		$content = trim(html_entity_decode($content, ENT_QUOTES, 'UTF-8'));

		$text = str_replace("\xC2\xA0", ' ', html_entity_decode(strip_tags($content, '<img><iframe><video><audio><table>'), ENT_QUOTES, 'UTF-8'));

		if (trim($text) === '') {
			return '';
		}

		return $content;
	}

	/**
	 * Format Items
	 *
	 * Renders the layout template once per saved YouTube Video / User Manual
	 * entry and concatenates the results. Nothing is shown while the product has
	 * no entries for the tab.
	 *
	 * @param string                            $template
	 * @param string                            $content_type
	 * @param array<int, array<string, mixed>>  $items
	 *
	 * @return string
	 */
	private function formatItems(string $template, string $content_type, array $items): string {
		$template = trim(html_entity_decode($template, ENT_QUOTES, 'UTF-8'));

		if ($template === '' || !$items) {
			return '';
		}

		$html = '';

		foreach ($items as $item) {
			$title = trim((string)($item['title'] ?? ''));
			$url   = trim((string)($item['url'] ?? ''));

			if ($url === '') {
				continue;
			}

			if ($content_type === 'youtube') {
				$video_id = $this->getYoutubeId($url);
				$title    = $title !== '' ? $title : 'Video';

				$placeholders = [
					'{{video_title}}' => htmlspecialchars($title, ENT_QUOTES, 'UTF-8'),
					'{{video_url}}'   => htmlspecialchars($url, ENT_QUOTES, 'UTF-8'),
					'{{video_id}}'    => htmlspecialchars($video_id, ENT_QUOTES, 'UTF-8'),
					'{{video_embed}}' => $video_id !== '' ? 'https://www.youtube.com/embed/' . htmlspecialchars($video_id, ENT_QUOTES, 'UTF-8') : htmlspecialchars($url, ENT_QUOTES, 'UTF-8')
				];
			} else {
				$title = $title !== '' ? $title : 'Download';

				$placeholders = [
					'{{manual_title}}' => htmlspecialchars($title, ENT_QUOTES, 'UTF-8'),
					'{{manual_url}}'   => htmlspecialchars($url, ENT_QUOTES, 'UTF-8')
				];
			}

			$html .= strtr($template, $placeholders);
		}

		return $html;
	}

	/**
	 * Format Warranty
	 *
	 * Renders the layout template with the product's warranty year and details.
	 * Hidden only when the product has neither.
	 *
	 * @param string               $template
	 * @param array<string, mixed> $content
	 *
	 * @return string
	 */
	private function formatWarranty(string $template, array $content): string {
		$template = trim(html_entity_decode($template, ENT_QUOTES, 'UTF-8'));

		$year    = trim((string)($content['warranty_year'] ?? ''));
		$details = trim(html_entity_decode((string)($content['warranty_details'] ?? ''), ENT_QUOTES, 'UTF-8'));

		if ($template === '' || ($year === '' && $details === '')) {
			return '';
		}

		return strtr($template, [
			'{{warranty_year}}'       => htmlspecialchars($year, ENT_QUOTES, 'UTF-8'),
			'{{warranty_year_label}}' => 'Warranty Period',
			'{{warranty_details}}'    => nl2br(htmlspecialchars($details, ENT_QUOTES, 'UTF-8'))
		]);
	}

	/**
	 * Get YouTube Id
	 *
	 * Extracts the video id from a watch, share (youtu.be) or embed URL. Returns
	 * an empty string when the URL is not recognised, so the raw URL is embedded
	 * instead.
	 *
	 * @param string $url
	 *
	 * @return string
	 */
	private function getYoutubeId(string $url): string {
		if (preg_match('#(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})#i', $url, $matches)) {
			return $matches[1];
		}

		return '';
	}
}
