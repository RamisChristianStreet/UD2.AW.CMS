<?php
// Afegir al final de LocalSettings.php
$wgEnableUploads = true;               // per pujar imatges (Special:Upload)
wfLoadExtension( 'SyntaxHighlight_GeSHi' ); // extensió lliure elecció (ve amb MediaWiki)
$wgDefaultSkin = 'vector';

// Grup "escriptor": pot crear/editar pàgines i pujar fitxers, no administrar
$wgGroupPermissions['escriptor']['read']=true;
$wgGroupPermissions['escriptor']['edit']=true;
$wgGroupPermissions['escriptor']['createpage']=true;
$wgGroupPermissions['escriptor']['upload']=true;
$wgGroupPermissions['escriptor']['reupload']=true;
// El grup "administrador" = grup sysop (+ bureaucrat) ja existent: Special:UserRights
$wgGroupPermissions['administrador'] = $wgGroupPermissions['sysop'];
