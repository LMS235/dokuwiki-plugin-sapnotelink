<?php

/**
 * DokuWiki Plugin sapnotelink (Action Component)
 *
 * @license GPL 2 http://www.gnu.org/licenses/gpl-2.0.html
 * @author  Florian Lamml <info@florian-lamml.de>
 */

use dokuwiki\Extension\ActionPlugin;
use dokuwiki\Extension\Event;
use dokuwiki\Extension\EventHandler;

class action_plugin_sapnotelink extends ActionPlugin
{
    /**
     * Register the event handlers
     *
     * @inheritdoc
     */
    public function register(EventHandler $controller)
    {
        if ($this->getConf('sapnotelink_toolbar_icon')) {
            $controller->register_hook('TOOLBAR_DEFINE', 'AFTER', $this, 'insertButton');
        }
    }

    /**
     * Add the SAP note button to the editor toolbar
     *
     * @param Event $event TOOLBAR_DEFINE event
     * @param mixed $param not used
     * @return void
     */
    public function insertButton(Event $event, $param)
    {
        $event->data[] = [
            'type'   => 'format',
            'title'  => $this->getLang('toolbar_icon'),
            'icon'   => '../../plugins/sapnotelink/images/sap.gif',
            'sample' => '123456',
            'open'   => 'sap#',
            'close'  => '',
            'block'  => false,
        ];
    }
}
