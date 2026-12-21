# Glossary Tooltip

The module highlights words from the Glossary vocabulary in text.
Click on a word to see its description.

Works on Drupal 9/10/11.

## Installation

    drush en glossary_tooltip

The module creates the Glossary vocabulary and enables the filter
in Basic HTML and Full HTML.

## Usage

Add terms to the Glossary vocabulary (name + description), then create
an article with these words. The words will be highlighted. If the description
is longer than 100 characters, it is cut and a Read more link is added.

## Uninstall

Disable the filter in text formats before uninstalling, otherwise Drupal
will not allow it.