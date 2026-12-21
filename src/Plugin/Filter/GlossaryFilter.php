<?php

namespace Drupal\glossary_tooltip\Plugin\Filter;

use Drupal\Component\Utility\Html;
use Drupal\Component\Utility\Unicode;
use Drupal\filter\FilterProcessResult;
use Drupal\filter\Plugin\FilterBase;

/**
 * Highlights glossary terms in text.
 *
 * @Filter(
 *   id = "glossary_tooltip",
 *   title = @Translation("Glossary tooltip"),
 *   description = @Translation("Highlights terms from the Glossary vocabulary and shows their description."),
 *   type = Drupal\filter\Plugin\FilterInterface::TYPE_TRANSFORM_IRREVERSIBLE,
 *   weight = 10
 * )
 */
class GlossaryFilter extends FilterBase {

  /**
   * The glossary vocabulary ID.
   */
  const VOCABULARY = 'glossary';

  /**
   * {@inheritdoc}
   */
  public function process($text, $langcode) {
    $result = new FilterProcessResult($text);
    $result->addCacheTags(['taxonomy_term_list:' . self::VOCABULARY]);

    $terms = \Drupal::entityTypeManager()->getStorage('taxonomy_term')->loadByProperties([
      'vid' => self::VOCABULARY,
      'status' => 1,
    ]);
    if (!$terms) {
      return $result;
    }

    $result->addAttachments(['library' => ['glossary_tooltip/tooltip']]);

    $by_name = [];
    foreach ($terms as $term) {
      $by_name[mb_strtolower($term->getName())] = $term;
    }

    $names = array_map(function ($name) {
      return preg_quote($name, '/');
    }, array_keys($by_name));
    usort($names, function ($a, $b) {
      return mb_strlen($b) - mb_strlen($a);
    });
    // Whole words only, and not inside HTML tags.
    $pattern = '/\b(' . implode('|', $names) . ')\b(?![^<]*>)/iu';

    $replace = function ($match) use ($by_name) {
      $term = $by_name[mb_strtolower($match[1])];
      $description = Html::decodeEntities(strip_tags($term->getDescription() ?? ''));

      $tooltip = Html::escape(Unicode::truncate($description, 100, TRUE, TRUE));
      if (mb_strlen($description) > 100) {
        $tooltip .= ' <a href="' . $term->toUrl()->toString() . '">' . $this->t('Read more') . '</a>';
      }

      return '<span class="glossary-term" tabindex="0">' . $match[1]
        . '<span class="glossary-term__tooltip">' . $tooltip . '</span></span>';
    };

    // Skip words inside links.
    $parts = preg_split('/(<a\b.*?<\/a>)/is', $text, -1, PREG_SPLIT_DELIM_CAPTURE);
    foreach ($parts as $i => $part) {
      if ($i % 2 === 0) {
        $parts[$i] = preg_replace_callback($pattern, $replace, $part);
      }
    }
    $text = implode('', $parts);

    $result->setProcessedText($text);
    return $result;
  }

}
