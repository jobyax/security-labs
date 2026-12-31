# La charte de mon blog

Sur ce blog, je parle de cybersécurité, surtout telle qu'on la vit en RDC. Il y sera question de failles, de mon laboratoire, de CTF, d'arnaques numériques et de la façon de s'en défendre. J'écris parce que ça m'aide à apprendre et parce que j'ai envie de partager ce que j'apprends pour que les gens soient mieux protégés. Je n'écris pas pour aider qui que ce soit à attaquer.

J'ai mis noir sur blanc ce que je m'autorise, ce que je m'interdis et ma façon de travailler. Vous pouvez ainsi vérifier que je tiens parole.

Une précision avant de commencer : je ne suis pas juriste. Je me base sur le Code du numérique (ordonnance-loi du 13 mars 2023), dans la version PDF diffusée par droitnumerique.cd. Ce n'est pas le Journal officiel et ce que vous lisez ici n'est pas un avis juridique. Quand je cite un article, j'essaie de bien séparer ce que dit le texte de ce que j'en comprends.

## Les règles que je me fixe

Je ne touche pas à un système qui n'est pas à moi, sauf si son propriétaire m'a donné son accord par écrit. Quand je montre une attaque, elle vient de mon labo, d'un CTF ou d'un environnement où j'ai clairement le droit de le faire.

Je publie pour expliquer et aider à se défendre, pas pour distribuer des armes. Je ne diffuse pas de données de victimes et je n'accuse personne sans preuve. Enfin, je dis d'où je tiens mes informations et je ne mélange pas la loi congolaise avec les bonnes pratiques internationales.

## Ce que vous trouverez ici

- Des attaques contre mes propres machines virtuelles et des applications prévues pour ça (DVWA, Juice Shop, etc.), dans un réseau isolé.
- Des write-ups de CTF (picoCTF, TryHackMe, Hack The Box, PortSwigger Academy…), quand la plateforme permet de les publier.
- Des explications sur des failles déjà connues et corrigées : d'où elles viennent, ce qu'elles permettent, comment les repérer et les corriger.
- Des analyses d'incidents à partir de sources publiques, ou de cas anonymisés que j'ai le droit de raconter.
- Des guides de défense : durcir un système, faire des sauvegardes, détecter une intrusion et y réagir.
- Des alertes sur les arnaques de chez nous : Mobile Money, WhatsApp, faux emplois, fraude bancaire.
- Le Code du numérique expliqué avec des mots simples.

## Ce que je ne ferai pas

- Scanner, tester ou exploiter un site ou un serveur qui n'est pas à moi sans accord écrit, même « juste pour voir ».
- Télécharger, conserver ou republier une base de données volée ou fuitée.
- Lancer un déni de service ou un test de charge sur le système de quelqu'un d'autre.
- Publier un exploit prêt à l'emploi, un malware, un kit de phishing ou tout outil fait pour commettre des infractions.
- Créer ou diffuser de fausses pages d'institutions, de banques ou d'opérateurs, même « pour la démonstration ».
- Tester des systèmes de l'État ou des infrastructures critiques en dehors d'un cadre officiel.
- Faire de l'OSINT sur des personnes.
- Désigner quelqu'un comme l'auteur d'une attaque sans preuve publique solide.
- Publier des captures, des numéros, des noms ou des détails qui permettraient de reconnaître une victime.

Je ne vends et ne distribue aucun service de chiffrement tant que je n'ai pas pris un avis juridique. Même prudence pour les audits et les tests d'intrusion payants : je n'en proposerai pas avant d'avoir vérifié les règles qui s'y appliquent.

## Ce que dit la loi

Voici les articles que je garde en tête. Les pages renvoient au PDF du Code, qui en compte 170, et les peines sont celles écrites dans le texte.

| Article (page)   | Ce qui est puni                                              | Ce que ça veut dire pour moi                                      |
| ---------------- | ------------------------------------------------------------ | ----------------------------------------------------------------- |
| 332 (p. 142)     | Accéder à un système ou s'y maintenir sans droit             | Ça concerne tout scan ou accès chez un tiers                      |
| 333 (p. 142)     | La même chose, avec obtention ou modification de données     | Une « preuve de concept » qui sort des données aggrave les choses |
| 334 (p. 142-143) | Intercepter sans droit des données en cours de transmission  | J'écoute le réseau dans mon labo et nulle part ailleurs           |
| 337 (p. 144)     | Interrompre un système sans droit                            | Pas de déni de service ni de test agressif                        |
| 338 (p. 144-145) | Diffuser un outil ou un programme conçu pour ces infractions | Pas d'exploit ni de malware sur le blog                           |
| 351 (p. 149)     | L'usurpation d'identité, phishing compris                    | Pas de simulation de phishing sans contrat                        |
| 360 (p. 152)     | La fausse information contre une personne                    | Pas d'accusation sans preuve                                      |
| 315 (p. 137)     | La tentative et la participation, punies comme l'infraction  | Préparer ou aider, ça compte aussi                                |

## Comment je situe chaque article

En tête de chaque publication, je précise d'où vient ce que je montre :

- « Laboratoire » : mes propres machines, coupées d'internet.
- « CTF » : une plateforme, dans le respect de ses règles.
- « Source publique » : des documents accessibles à tous, sans accès à aucun système.
- « Autorisation écrite » : un travail fait avec l'accord signé du propriétaire, raconté de façon anonyme.

Si un test concerne une vraie organisation, il me faut d'abord une lettre d'autorisation. Elle doit dire exactement quelles adresses et applications sont concernées, ce qui est permis ou interdit, à quelles dates, qui appeler en cas d'urgence et comment les résultats restent confidentiels. Je la conserve, car c'est ma preuve que j'avais le droit d'être là.

## Si je tombe sur une faille

Je ne vais pas chercher des failles chez les autres. Si j'en aperçois une par hasard, je m'arrête, je ne télécharge rien et je note le strict nécessaire.

Je préviens d'abord le propriétaire, en quelques lignes, sans détail qui permettrait de l'exploiter. S'il ne répond pas, ou si le système est public ou critique, j'envisage de contacter l'ANCY, dont les missions touchent aux cyber-vulnérabilités (art. 278 et 297, p. 123 et 130). La loi ne m'y oblige pas, et le faire ne me protège pas.

Je garde tous les échanges. Je publie seulement après la correction, ou après un délai raisonnable, et jamais de quoi refaire l'attaque.

On appelle cette démarche la divulgation coordonnée. C'est une pratique reconnue à l'international, mais la loi congolaise ne la définit pas et elle ne me couvre pas juridiquement.

## Ce que je publie

- Des tutoriels pas à pas, que vous pouvez refaire dans un labo.
- Des write-ups de CTF, avec mon raisonnement, les fois où je me suis planté, ce que j'en retiens et la correction.
- Des analyses de CVE sur des failles déjà corrigées, sans exploit prêt à servir.
- Des analyses d'incidents, à partir de sources publiques ou de cas anonymisés.
- Des alertes courtes pour tout le monde : ce qui se passe, comment le reconnaître, quoi faire.
- Des guides de défense.
- Des articles sur le droit et l'éthique, avec les numéros d'articles et les pages.

J'indique toujours le niveau (débutant, intermédiaire ou avancé) et le risque de publication. « Vert » veut dire que c'est purement pédagogique, « orange » que j'ai dû relire avec plus d'attention. Ce qui serait « rouge », je ne le publie pas.

## Ma façon d'écrire

Je choisis un sujet que j'ai testé moi-même en labo ou que je peux appuyer sur des sources. Je pars de la source d'origine (avis de l'éditeur, fiche CVE, texte de loi), et pour affirmer quelque chose sur un incident ou une organisation, il m'en faut deux, indépendantes.

J'explique les mots techniques dès qu'ils arrivent. Je montre la logique et la défense, pas la recette de l'attaque, et je finis sur la manière d'éviter le problème dans la vraie vie. Quand le droit est concerné, j'ajoute un encadré avec l'article et la page, en disant ce qui est la loi, ce qui est mon interprétation et ce que je recommande.

Voici le plan que je suis :

```markdown
# Titre précis

Cadre : Laboratoire / CTF / Source publique / Autorisation écrite
Niveau : Débutant / Intermédiaire / Avancé
Risque : Vert / Orange

## En deux phrases

## Ce qu'il faut savoir avant

## Les étapes (et ce qu'on doit obtenir à chacune)

## Comment s'en protéger

## Ce que dit la loi congolaise (si utile)

## Sources
```

Avant de publier, je relis en vérifiant ceci :

- [ ] La démonstration vient d'un labo, d'un CTF ou d'une autorisation écrite.
- [ ] Rien dans l'article ne peut servir directement à attaquer.
- [ ] Aucun nom, numéro, capture ou donnée ne permet d'identifier quelqu'un.
- [ ] La faille est corrigée, ou le propriétaire a eu le temps de le faire.
- [ ] Les faits sur une organisation sont confirmés par deux sources.
- [ ] La plateforme CTF autorise la publication de la solution.
- [ ] Les contenus sponsorisés et les liens d'affiliation sont signalés comme publicité (art. 66).
- [ ] Les liens frauduleux sont désactivés, par exemple `exemple[.]cd`.

## Vous et vos données

Je collecte le moins possible. Au lancement, il n'y aura ni commentaires ni cookies de suivi.

Je n'ouvrirai une newsletter qu'après avoir vérifié le côté juridique : déclaration auprès de l'autorité (art. 186), consentement que je peux prouver (art. 68 et 196), lien de désabonnement (art. 348) et information claire au moment de la collecte (art. 220). L'inscription sera réservée aux 18 ans et plus (art. 247). Mes mentions légales sont sur le site (art. 288).

## Les limites de cette charte

Je travaille à partir d'une copie du Code, pas du Journal officiel, et je n'ai pas les arrêtés d'application. Je n'ai pas non plus lu chaque article en détail, donc une disposition a pu m'échapper.

D'après une source de presse, l'ANCY a été créée en mai 2026 et des arrêtés sur les audits et les prestataires étaient en cours de validation en novembre 2026. Je n'ai pas pu confirmer qu'ils sont publiés. Je mettrai la charte à jour en conséquence.

Cette page ne remplace pas un avocat. Si vous y voyez une erreur ou une règle dépassée, dites-le-moi.

_Dernière mise à jour : décembre 2026._
