# Native CSS and Class Customization

The package renders a single framework-independent Blade layout and ships its own stylesheet.
Tailwind, Bootstrap, and other CSS frameworks are optional.

## Import the stylesheet

Import the package stylesheet from the host application's `resources/css/app.css`:

```css
@import '../../vendor/developerawam/livewire-datatable/resources/css/livewire-datatable.css';
```

The stylesheet defines semantic `lwd-*` classes and responsive table overflow. Its rules are
placed in the CSS `components` layer so utility classes from a framework and application CSS
can take precedence.

## Customize classes

Existing `theme` keys are retained. The component adds the matching semantic class and then
appends the configured value, allowing framework classes or custom classes to be supplied:

```php
'theme' => [
    'table' => 'table table-hover',
    'tr' => 'custom-row',
    'td_status' => 'text-center',
],
```

Overrides can also be passed to an individual component through its `theme` parameter. Custom
styles can target semantic classes (such as `.lwd-table`) or the existing `data-class` attributes.

## Dark mode

The native stylesheet switches to its dark palette when a `.dark` ancestor contains the table:

```html
<html class="dark">
    <!-- Application -->
</html>
```

## Migration from the template selector

The `template`, `DATATABLE_TEMPLATE`, and `bootstrap_theme` options are no longer used. Remove
them from published configuration and environment files, then import the native stylesheet.
Existing `theme` keys remain available for framework and application class overrides. If the
application published an older config file, clear its former Tailwind utility defaults to get the
native v3 appearance; add back only intentional custom classes.
