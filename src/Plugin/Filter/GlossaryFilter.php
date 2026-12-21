<?php

namespace Drupal\glossary_tooltip\Plugin\Filter;

use Drupal\filter\FilterProcessResult;
use Drupal\filter\Plugin\FilterBase;

/**
 * Highlights glossary terms in text and adds their description.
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
   * {@inheritdoc}
   */
  public function process($text, $langcode) {
    return new FilterProcessResult($text);
  }

}