1.Mission globale
Créer une page PHP modulaire qui charge une liste d’articles stockée dans un tableau et l’affiche proprement dans la page d’accueil.

2.Plan des sous-tâches
| Étape | Action | Fichier cible | Condition de validation |
|:---:|---|---|---|
| 1 | Déclarer le tableau des articles en PHP. | data/articles.php | Le fichier contient un tableau $articles avec 3 articles valides. |
| 2 | Créer une fonction de formatage d’un article. | includes/functions.php | La fonction prend un article en paramètre et retourne un HTML propre. |
| 3 | Inclure les données et afficher les articles avec une boucle foreach. | index.php | La boucle parcourt les 3 articles sans erreur de syntaxe. |
| 4 | Tester et vérifier l'affichage dans le navigateur. | Navigateur Web | Les 3 articles s'affichent correctement avec leur titre et leur résumé, sans erreur PHP. |

3.Vérification finale
La dernière étape est consacrée à la vérification visuelle et fonctionnelle afin de s'assurer que les 3 articles s'affichent correctement dans la page d'accueil.