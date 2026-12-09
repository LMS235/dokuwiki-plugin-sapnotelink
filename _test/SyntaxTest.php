<?php

namespace dokuwiki\plugin\sapnotelink\test;

use DokuWikiTest;

/**
 * Tests for the SAP#1234 syntax
 *
 * @group plugin_sapnotelink
 * @group plugins
 */
class SyntaxTest extends DokuWikiTest
{
    protected $pluginsEnabled = ['sapnotelink'];

    /**
     * @param string $text wiki text
     * @return string XHTML
     */
    protected function render($text): string
    {
        $info = [];
        return p_render('xhtml', p_get_instructions($text), $info);
    }

    public function testLink(): void
    {
        $html = $this->render('see SAP#1234, sap#7 and (SAP#1234567890)');

        $this->assertStringContainsString(
            '<a href="https://me.sap.com/notes/1234" target="_blank" rel="noopener noreferrer">',
            $html
        );
        $this->assertStringContainsString('alt="SAP Note" /> 1234</a>', $html);
        $this->assertStringContainsString('href="https://me.sap.com/notes/7"', $html);
        $this->assertStringContainsString('href="https://me.sap.com/notes/1234567890"', $html);
    }

    public function testNoLink(): void
    {
        $html = $this->render('sap#12345678901 Sap#5 SAP#');
        $this->assertStringNotContainsString('<a ', $html);
        $this->assertStringContainsString('sap#12345678901', $html);
    }

    /**
     * Compatibility: links inside formatting and directly after other characters, like in former versions
     */
    public function testLinkInFormattingAndWords(): void
    {
        $html = $this->render('__SAP#11__ **SAP#22** mysap#33 Hinweis:SAP#44');

        foreach (['11', '22', '33', '44'] as $note) {
            $this->assertStringContainsString('href="https://me.sap.com/notes/' . $note . '"', $html);
        }
    }

    public function testConfiguredUrl(): void
    {
        global $conf;
        $conf['plugin']['sapnotelink']['sapnoteurl'] = 'https://example.com/notes/?x="y"&n=/';

        $html = $this->render('SAP#42');
        $this->assertStringContainsString('href="https://example.com/notes/?x=&quot;y&quot;&amp;n=/42"', $html);
    }

    public function testOldInstructionFormat(): void
    {
        $plugin = plugin_load('syntax', 'sapnotelink');
        $renderer = new \Doku_Renderer_xhtml();

        $this->assertTrue($plugin->render('xhtml', $renderer, ['SAP#4711', DOKU_LEXER_SPECIAL]));
        $this->assertStringContainsString('notes/4711"', $renderer->doc);
        $this->assertFalse($plugin->render('xhtml', $renderer, ['SAP#47x1', DOKU_LEXER_SPECIAL]));
        $this->assertFalse($plugin->render('xhtml', $renderer, []));
    }

    public function testOtherFormats(): void
    {
        // other formats (e.g. ODT export) get the plain number via cdata()
        $plugin = plugin_load('syntax', 'sapnotelink');
        $renderer = new \Doku_Renderer_xhtml();

        $this->assertTrue($plugin->render('odt', $renderer, ['note' => '1234']));
        $this->assertSame('1234', $renderer->doc);
    }

    public function testToolbarButton(): void
    {
        global $conf;
        $conf['plugin']['sapnotelink']['sapnotelink_toolbar_icon'] = 1;

        $action = plugin_load('action', 'sapnotelink');
        $data = [];
        $event = new \dokuwiki\Extension\Event('TOOLBAR_DEFINE', $data);
        $action->insertButton($event, null);

        $this->assertSame('sap#', $data[0]['open']);
        $this->assertSame('../../plugins/sapnotelink/images/sap.gif', $data[0]['icon']);
    }
}
