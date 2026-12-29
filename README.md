# MemberQRCode


Basierend auf dem RFC 6350 (https://datatracker.ietf.org/doc/html/rfc6350) koennen VCards als QRCode erstellt werden.
Diese werden auf der Webseite mittels InsertTag eingefuegt. Somit ist eine schnelle Adressweitergabe und Aufnahme in das eigene Kntaktverzeichniss am Smartphone moeglich.


Voraussetzungen: PHP 8.3 und Contao 5.7 bzw. PHP 8.4 und Contao 6.0.

Mittels MemberID {{qrcode::1}} oder, falls eine Erweiterung das Feld `alias` in `tl_member` anlegt, auch die Nutzung des Alias {{qrcode::stefan-lindecke}}


Das Ausgabeformat kann mittels 2 Parameter gesteuert werden. {{qrcode::1::raw}}
Valide Typen sind 
- raw, liefert die vCard zurück
- png
- jpg
- gif
- svg
- text
- json

Weiter Konfigurationsmoeglichkkeiten sind hier das verwendete Template und die entsprchende Versionsgroesse.
Small benoetigt eine Version von 14, default eine von 22.


Beispiel
--------

{{qrcode::2::png::vcard_small::10::2::Dies ist der QR Code fuer meine vCard}}

InsertTag | MemberId | OutputFormat | Template | Version | Scale | AltText
--------- | -------- | ------------ | -------- | ------- | ----- | -------
qrcode | 2 | png | vcard_small | 14 | 2 | Dies ist der QR Code fuer meine vCard

Beispiele fuer Version: https://www.qrcode.com/en/about/version.html


Eigene Templates
----------------

Eigene Vorlagen als Twig-Datei in `templates/` ablegen, z.B. `templates/vcard_custom.html.twig`, und im InsertTag als Template `vcard_custom` angeben.

`autoescape false` ist noetig, damit Sonderzeichen wie `&` nicht als HTML kodiert im QR-Code landen:

```twig
{% autoescape false %}
ORG:{{ company }}
URL;WORK:{{ website }}
URL;PRIVATE:{{ website }}
EMAIL;type=WORK;type=PREF:{{ email }}
{% endautoescape %}
```

In der RAW Ausgabe erscheint:
```
ORG:ktrion
URL;WORK:https://ktrion.de
URL;PRIVATE:https://ktrion.de
EMAIL;type=WORK;type=PREF:hallo@ktrion.de
```

Wichtig hierbei ist, das jede Information in einer eigenen Zeile steht.

Bestehende `.html5` Templates funktionieren nur noch in Contao 5.7. Contao 6.0 unterstuetzt ausschliesslich Twig, dort muessen sie umgestellt werden: aus `<?= $this->company; ?>` wird `{{ company }}`, die zusaetzlichen Leerzeilen entfallen.


Entwicklung
-----------

```bash
composer install
composer ecs:check
composer phpstan
composer rector:check
```

`composer ecs:fix` und `composer rector:fix` wenden die Aenderungen an.
