<?php
/**
 * Un racconto (profilo della compilazione) non ha una pagina sua: chi ci arriva va alla compilazione
 * con quel profilo già scelto.
 */
go($page->parent()->url() . '?profilo=' . rawurlencode($page->slug()) . '&inizia=1');
