<?php
function h(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function generate_access_code(): string {
    $w = ['adler','apfel','atlas','baer','ball','baum','blitz','blume','boot',
          'breze','buch','dachs','delta','echo','eiche','elch','eule','feuer',
          'fluss','frosch','fuchs','gabel','gans','golf','hase','helm','igel',
          'jagd','karte','katze','kiefer','kiste','lampe','lerche','luchs',
          'maus','meise','mond','nadel','nebel','nuss','ochs','pfeil','pferd',
          'pilz','quelle','rabe','regen','rose','sonne','specht','stern',
          'storch','taube','tiger','tinte','ufer','vogel','wachs','wald',
          'welle','wolf','wurm','zebra','ziege','zopf'];
    return $w[array_rand($w)] . '-' . $w[array_rand($w)];
}

function role_label(string $role): string {
    return match($role) {
        'admin'       => 'Admin',
        'organisator' => 'Organisator',
        'lehrer'      => 'Lehrer',
        default       => 'Unbekannt',
    };
}
