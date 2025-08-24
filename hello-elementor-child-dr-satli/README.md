# Hello Elementor Child - Dr. Satli

Ce thème enfant est prêt pour Elementor et optimisé pour de bonnes pratiques SEO/Perf. Il sert de base pour votre site WordPress local (Local by Flywheel)

## Installation
1. Ouvrez votre site Local > bouton «Open site folder» > `app/public/wp-content/themes/`
2. Copiez le dossier `hello-elementor-child-dr-satli` dans `themes/`
3. Dans WordPress > Apparence > Thèmes: activez «Hello Elementor Child - Dr. Satli»
4. Assurez-vous que le thème parent «Hello Elementor» est installé/activé (requis).

## Elementor
- Créez vos pages avec le template «Elementor Full Width (No Title)»
- Utilisez les Global Colors/Fonts dans Elementor pour suivre la palette teal (#0d9488)
- Réglages Elementor > Experiments: Flexbox Container, Optimized DOM Output, Load Fonts Locally, Inline Font Icons = ON

## SEO/OG
- Recommandé: installez Rank Math et configurez le type Schema «Physician»
- Placeholders inclus pour l’image sociale par défaut:
  - `assets/images/og-default.svg` (déjà fourni, 1200x630)
  - Si vous ajoutez `assets/images/og-default.jpg`, le thème utilisera en priorité le JPG (recommandé pour les réseaux sociaux), sinon il tombera en repli sur le SVG.
- Vous pouvez aussi téléverser votre image dans la médiathèque, puis définir «Personnaliser > Identité du site» > `drsatli_default_og_image_id` (le thème utilisera cette image avant les placeholders).

## Performances
- Configurez LiteSpeed Cache (minify, defer JS, lazy load). Excluez l’éditeur Elementor/preview du cache.
- Convertissez vos images clés en WebP. Définissez des dimensions aux images Elementor pour limiter le CLS.

## Assets
- Placez vos images dans `assets/images/` et icônes dans `assets/icons/` du thème si nécessaire. Adaptez les URLs via Elementor.

## Snippets utiles (si plugin «Code Snippets»)
- Désactiver emojis, limiter révisions, réduire heartbeat (voir `functions.php` pour exemples).

## Notes
- Les balises OG/Twitter minimales sont dans `header.php` mais seront remplacées/complétées par votre plugin SEO.
- Ce thème est volontairement léger pour laisser Elementor gérer la mise en page.
