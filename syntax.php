<?php

/**
 * DokuWiki Plugin sapnotelink (Syntax Component)
 *
 * Converts SAP#1234 or sap#1234 into a link to the SAP note.
 *
 * @license GPL 2 http://www.gnu.org/licenses/gpl-2.0.html
 * @author  Florian Lamml <info@florian-lamml.de>
 */

use dokuwiki\Extension\SyntaxPlugin;

class syntax_plugin_sapnotelink extends SyntaxPlugin
{
    /** @inheritdoc */
    public function getType()
    {
        return 'substition';
    }

    /** @inheritdoc */
    public function getPType()
    {
        return 'normal';
    }

    /** @inheritdoc */
    public function getSort()
    {
        return 256;
    }

    /**
     * Matches SAP# or sap# followed by 1 - 10 digits, not inside a word (longer numbers are not linked)
     *
     * @inheritdoc
     */
    public function connectTo($mode)
    {
        $this->Lexer->addSpecialPattern(
            '(?<![A-Za-z0-9_])(?:SAP|sap)#[0-9]{1,10}(?![0-9])',
            $mode,
            'plugin_sapnotelink'
        );
    }

    /**
     * Extract the note number once at parse time, the result is cached with the instructions
     *
     * @inheritdoc
     */
    public function handle($match, $state, $pos, Doku_Handler $handler)
    {
        return ['note' => substr($match, 4)];
    }

    /** @inheritdoc */
    public function render($format, Doku_Renderer $renderer, $data)
    {
        $note = $this->getNoteNumber($data);
        if ($note === '') return false;

        if ($format === 'xhtml') {
            $url = rtrim((string)$this->getConf('sapnoteurl'), '/') . '/' . $note;

            // the link text is "<icon alt> <number>", e.g. "SAP Note 1234"
            $renderer->doc .= '<a href="' . hsc($url) . '" target="_blank" rel="noopener noreferrer">'
                . '<img src="' . DOKU_BASE . 'lib/plugins/sapnotelink/images/sap.gif"'
                . ' width="16" height="16" alt="' . hsc(trim($this->getLang('url_alt'))) . '" /> '
                . $note . '</a>';
            return true;
        }

        // all other formats (ODT export, metadata, ...) get the plain note number
        $renderer->cdata($note);
        return true;
    }

    /**
     * Get the note number from the handler data
     *
     * Also accepts the data format of older plugin versions ([match, state]),
     * which may still be present in the instruction cache after an update.
     *
     * @param mixed $data handler data
     * @return string note number (digits only) or empty string
     */
    protected function getNoteNumber($data)
    {
        if (isset($data['note'])) {
            $note = (string)$data['note'];
        } elseif (isset($data[0])) {
            $note = substr((string)$data[0], 4);
        } else {
            return '';
        }

        return ctype_digit($note) ? $note : '';
    }
}
