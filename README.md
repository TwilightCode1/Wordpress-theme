# Laborator WordPress – Tema Personalizată

## Descrierea lucrării de laborator
Acest laborator presupune crearea unei **teme WordPress personalizate**. Tema include elemente de bază precum antet, subsol, conținut principal, bara laterală, precum și șabloane pentru postări, pagini și arhive. De asemenea, sunt folosite funcții WordPress pentru includerea fișierelor comune și pentru încărcarea stilurilor.

Tema respectă structura minimă obligatorie: `style.css` și `index.php`, și include fișiere adiționale:
- `header.php` – antetul site-ului  
- `footer.php` – subsolul site-ului  
- `sidebar.php` – bara laterală  
- `single.php` – afișarea postărilor individuale  
- `page.php` – afișarea paginilor statice  
- `archive.php` – afișarea arhivelor postărilor  
- `comments.php` – afișarea comentariilor  
- `functions.php` – încărcarea stilurilor și funcționalități suplimentare  

---

## Instrucțiuni pentru rularea proiectului

1. Asigură-te că ai instalat un server local (ex: **XAMPP**, **Laragon** sau **MAMP**).  
2. Copiază folderul temei în directorul: wp-content/themes/tema-mea al instalării WordPress (ex: `site-cms-2/wp-content/themes/tema-mea`).  
3. Accesează panoul de administrare WordPress: http://localhost/site-cms-2/wp-admin
4. Mergi la **Appearance → Themes** și activează tema **Tema Mea**.  
5. Poți crea postări sau pagini pentru a testa tema.  

---

## Documentație succintă pentru temă

### Fișiere principale
- `style.css` – conține metadatele temei și stilurile CSS  
- `index.php` – șablon fallback pentru pagini și postări  
- `header.php` / `footer.php` / `sidebar.php` – elemente comune incluse cu funcțiile WordPress `get_header()`, `get_footer()`, `get_sidebar()`  
- `single.php` – afișează postările individuale  
- `page.php` – afișează paginile statice  
- `archive.php` – afișează arhivele postărilor  
- `comments.php` – afișează comentariile  
- `functions.php` – încarcă stilurile și poate extinde funcționalități  

---

### Exemple de utilizare a temei

**1. Afișarea ultimelor 5 postări pe pagina principală**  

În `index.php`:

```php
<?php
$query = new WP_Query(array('posts_per_page' => 5));
if ($query->have_posts()) :
 while ($query->have_posts()) : $query->the_post();
     the_title('<h3>', '</h3>');
     the_excerpt();
 endwhile;
 wp_reset_postdata();
endif;
?>
```

**2. Include header, footer și sidebar**

```php
<?php get_header(); ?>
<main>
    <!-- Conținutul principal -->
</main>
<?php get_sidebar(); ?>
<?php get_footer(); ?>
```