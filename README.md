<div align="center">

# Laravel Livewire DataTable

**Turn any Eloquent query or API into a polished, interactive data table — in minutes, not days.**

A production-ready DataTable component for **Laravel Livewire 4** with server-side search, sorting, filtering, pagination, row selection, and Excel/PDF export — all without writing a single line of JavaScript.

<br/>

[![Latest Version on Packagist](https://img.shields.io/packagist/v/developerawam/livewire-datatable.svg?style=flat-square&label=version&color=6366f1)](https://packagist.org/packages/developerawam/livewire-datatable)
[![Total Downloads](https://img.shields.io/packagist/dt/developerawam/livewire-datatable.svg?style=flat-square&label=downloads&color=0ea5e9)](https://packagist.org/packages/developerawam/livewire-datatable)
[![GitHub Stars](https://img.shields.io/github/stars/restu-lomboe/datatable-livewire?style=flat-square&color=f59e0b&logo=github)](https://github.com/restu-lomboe/datatable-livewire)
[![License](https://img.shields.io/badge/license-MIT-22c55e?style=flat-square)](LICENSE.md)

[![PHP](https://img.shields.io/badge/php-%5E8.2-777bb4?style=flat-square&logo=php&logoColor=white)](#-requirements)
[![Laravel](https://img.shields.io/badge/laravel-%5E12.0%20%7C%20%5E13.0-ff2d20?style=flat-square&logo=laravel&logoColor=white)](#-requirements)
[![Livewire](https://img.shields.io/badge/livewire-%5E4.0-fb70a9?style=flat-square&logo=livewire&logoColor=white)](#-requirements)
[![No CSS Framework Required](https://img.shields.io/badge/css-none%20required-64748b?style=flat-square)](#-requirements)

[![Tests](https://img.shields.io/badge/tests-184%20passed-22c55e?style=flat-square&logo=pest&logoColor=white)](#-testing)
[![Coverage](https://img.shields.io/badge/coverage-97.3%25-22c55e?style=flat-square)](#-testing)
[![Pest](https://img.shields.io/badge/pest-4.x-22c55e?style=flat-square)](https://pestphp.com)

<br/>

[**Installation**](#-installation) · [**Quick Start**](#-quick-start) · [**Features**](#-features) · [**Exports**](#-exporting-data) · [**Changelog**](CHANGELOG.md) · [**Report an Issue**](https://github.com/restu-lomboe/datatable-livewire/issues)

<br/>

<img src="datatable.png" alt="Laravel Livewire DataTable — native theme preview" width="880" />

<sub>Native, framework-independent theme with light &amp; dark mode support.</sub>

</div>

---

## 🎯 Quick Overview

- **Zero Configuration** — Point it at an Eloquent model or API endpoint and define your columns; everything else works out of the box.
- **Server-Side Performance** — Search, sort, filter, and paginate thousands of records without loading them all into the browser.
- **Livewire 4 Native** — Fully reactive UI powered by Livewire, with no custom JavaScript to write or maintain.
- **Framework Agnostic** — Ships with a native CSS theme, dark mode, responsive layouts, and per-component `theme` overrides.
- **Export Ready** — Excel and PDF exports with custom column selection, paper options, and conditional row highlighting.
- **Production Tested** — Built for real-world applications with XSS-safe rendering, schema caching, and session persistence.

## 📚 Table of Contents

- [Features](#-features)
- [Requirements](#-requirements)
- [Installation](#-installation)
- [Quick Start](#-quick-start)
- [Basic Usage](#-basic-usage)
  - [Columns](#columns)
  - [Searching](#searching)
  - [Sorting](#sorting)
  - [Value Formatting](#value-formatting)
  - [Chaining Formatters](#chaining-formatters)
  - [Row Selection](#checkbox--row-selection)
- [Advanced Features](#-advanced-features)
  - [Relationships](#relationships)
  - [Custom Query Scopes](#custom-query-scopes)
  - [Custom Cell Templates](#custom-cell-templates)
  - [Default Sort Configuration](#default-sort-configuration)
  - [Advanced Dynamic Filtering](#advanced-dynamic-filtering)
  - [Date Range Filter](#date-range-filter)
- [Exporting Data](#-exporting-data)
  - [Conditional Row Highlighting](#conditional-row-highlighting)
  - [Custom Export (Column Selection)](#custom-export-column-selection)
- [Customization](#-customization)
  - [Native CSS](#native-css)
  - [Theme Class Overrides](#theme-class-overrides)
  - [Dynamic CSS Classes](#dynamic-css-classes)
  - [Dark Mode Support](#dark-mode-support)
  - [Pagination Options](#pagination-options)
  - [Schema Cache](#schema-cache)
- [API Integration](#-api-integration)
- [Testing](#-testing)
- [AI Skill for Agents (Laravel Boost & Opencode)](#-ai-skill-for-agents-laravel-boost--opencode)
- [Upgrading](#-upgrading)
- [Troubleshooting](#-troubleshooting)
- [Support](#-support)

## ✨ Features

| Feature                      | Description                                                          |
| ---------------------------- | -------------------------------------------------------------------- |
| ⚡ **Server-Side Rendering** | Handle thousands of records efficiently                              |
| 🔍 **Smart Search**          | Live search with intelligent debouncing across multiple columns      |
| 📊 **Column Sorting**        | Sort by any column, including relationship data                      |
| 🔤 **Advanced Filtering**    | Multi-column filtering with intuitive UI                             |
| 📅 **Date Range Filter**     | Dedicated date range filter with auto-detected date columns          |
| 📄 **Pagination**            | Fully customizable pagination with per-page options                  |
| 📤 **Data Export**           | Export to Excel and PDF with custom column selection and PDF options |
| 🎨 **Dynamic Styling**       | All CSS classes configurable from config file                        |
| 🌙 **Dark Mode**             | Native dark mode styles activated by a `.dark` ancestor              |
| 📱 **Responsive Design**     | Mobile-friendly on all screen sizes                                  |
| 🔗 **Relationships**         | Display and sort by related model data using dot notation            |
| 🎯 **Custom Templates**      | Create custom cell content with Blade components                     |
| 🛠 **Event System**          | Built-in event handling for user interactions                        |
| 🔧 **Zero Config**           | Works out of the box with sensible defaults                          |
| 🎨 **Framework Independent** | Native CSS styles with optional framework/custom class overrides     |
| 📋 **Row Numbering**         | Smart "no" column with consistent sequential numbering               |

## 📋 Requirements

- **PHP**: ^8.2
- **Laravel**: ^12.0 || ^13.0
- **Livewire**: ^4.0
- **CSS Framework**: None required

### Browser Support

All modern browsers (Chrome, Firefox, Safari, Edge)

## 📦 Installation

### 1. Install Package

```bash
composer require developerawam/livewire-datatable
```

### 2. Import the package stylesheet

Add the native stylesheet to `resources/css/app.css`:

```css
@import "../../vendor/developerawam/livewire-datatable/resources/css/livewire-datatable.css";
```

The package provides its own responsive styles and does not require Tailwind, Bootstrap,
or another CSS framework. Framework and application classes can still be supplied through
the `theme` configuration or the component's `theme` parameter.

#### Responsive table mode

Tables use horizontal scrolling on small screens by default. To show each row as a card below
640px instead, set the global config or override it for one table:

```php
// config/livewire-datatable.php
'responsive' => ['mode' => 'cards'],
```

```blade
<livewire:livewire-datatable
    :model="$model"
    :columns="$columns"
    responsive-mode="cards" />
```

The per-table `responsive-mode` value overrides the config. Supported values are `scroll` and
`cards`; card mode only changes the layout below 640px, and uses the column labels as card field
labels. At wider sizes, both modes render as a table.

### 3. (Optional) Publish Configuration

```bash
php artisan vendor:publish --tag="livewire-datatable-config"
```

This allows you to customize default settings in `config/livewire-datatable.php`

### 4. (Optional) Configure Schema Cache

For production, schema introspection is cached to avoid repeated `information_schema` queries on every request:

```env
DATATABLE_SCHEMA_CACHE_TTL=3600  # seconds, default 3600 (1 hour). Set 0 to disable.
```

Clear cache after migrations: `php artisan cache:forget livewire-datatable:schema:*` or call `DataTable::clearSchemaCache()`.

### 5. (Optional) Configure Session Search

Advanced filter & global search persist automatically in the Laravel session (per table):

```env
DATATABLE_SESSION=true  # false = disable, closing the panel will reset again
```

## 🚀 Quick Start

Create a fully functional DataTable in under 2 minutes.

### 1. Create Livewire Component

```bash
php artisan make:livewire UsersTable
```

### 2. Setup Component

```php
<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;

class UsersTable extends Component
{
    public function render()
    {
        return view('livewire.users-table', [
            'model' => User::class,
            'columns' => [
                'id' => 'ID',
                'name' => 'Name',
                'email' => 'Email',
                'created_at' => 'Joined'
            ],
            'searchable' => ['name', 'email']
        ]);
    }
}
```

### 3. Create View

```blade
{{-- resources/views/livewire/users-table.blade.php --}}
<div>
    <livewire:livewire-datatable
        :model="$model"
        :columns="$columns"
        :searchable="$searchable" />
</div>
```

### 4. Use in Blade

```blade
<livewire:users-table />
```

**Done!** You now have a fully functional DataTable with search, sorting, and pagination.

## 📖 Basic Usage

### Columns

Define what data to display and how to label it:

```php
'columns' => [
    'id' => 'ID',
    'name' => 'Full Name',
    'email' => 'Email Address',
    'created_at' => 'Joined Date',
    'department.name' => 'Department',  // Relationship data
]
```

### Searching

Make columns searchable:

```php
'searchable' => ['name', 'email', 'department.name']
```

#### Initial Search via Mount

Set an initial table search directly from mount — this populates the search input and filters the table immediately (search-only, not advanced filter):

```php
// In Livewire component
return view('livewire.users-table', [
    'model' => User::class,
    'columns' => [...],
    'searchable' => ['name', 'email'],
    'search' => 'john', // auto-applied to table search
]);
```

```blade
<livewire:livewire-datatable
    :model="$model"
    :columns="$columns"
    :searchable="$searchable"
    :search="'john'" />
```

The `search` mount param is table-specific (not advanced filter) and is session-persisted per table (`DATATABLE_SESSION=true`). Clearing the input clears the filter.

### Sorting

Control which columns can be sorted:

```php
// By default, all columns are sortable
// Prevent sorting on specific columns:
'unsortable' => ['actions', 'avatar']
```

### Value Formatting

Format column values automatically using formatters.

#### Simple Formatters

Use simple string formatters for common formats:

```php
'formatters' => [
    'created_at' => 'datetime',    // Format as datetime
    'updated_at' => 'date',        // Format as date
    'balance' => 'currency',       // Format as currency
    'is_active' => 'boolean',      // Format as Yes/No
]
```

#### Advanced Formatters

For complex formatting, use array syntax:

```php
'formatters' => [
    'description' => [
        'type' => 'words',
        'options' => ['words' => 10, 'end' => '...']
    ],
    'title' => [
        'type' => 'limit',
        'options' => ['length' => 50, 'end' => '...']
    ],
    'price' => [
        'type' => 'money',
        'options' => [
            'symbol' => '$',
            'decimals' => 2,
            'decimal_point' => '.',
            'thousand_sep' => ','
        ]
    ],
]
```

#### Chaining Formatters

Combine text formatters from left to right using `and`, `|`, or `->`. Inline arguments are supported
for `replace` and `capitalize`:

```php
'formatters' => [
    'name' => 'capitalize',
    'slug' => 'replace("_", "-")',
    'label' => 'replace("_", " ") and capitalize("words")',
    'code' => 'uppercase|replace("-", "")',
],
```

For longer chains, formatter options can also be supplied per column:

```php
'formatters' => [
    'label' => 'capitalize and replace',
],
'formatterOptions' => [
    'label' => [
        'mode' => 'words',
        'search' => '_',
        'replace' => ' ',
    ],
],
```

`replace` accepts `search`/`replace` options or positional arguments. `capitalize` uses the first
letter by default; pass `mode => 'words'` or use `capitalize("words")` to title-case each word.

#### Available Formatters

| Formatter                  | Usage                          | Options                                          |
| -------------------------- | ------------------------------ | ------------------------------------------------ |
| `date`                     | Format as date                 | `format: 'Y-m-d'`                                |
| `datetime`                 | Format as datetime             | `format: 'Y-m-d H:i:s'`                          |
| `time`                     | Format as time                 | `format: 'H:i:s'`                                |
| `number`                   | Add thousands separator        | —                                                |
| `currency`                 | Format as currency             | `symbol, decimals, decimal_point, thousand_sep`  |
| `boolean`                  | Convert to Yes/No              | `true, false`                                    |
| `uppercase`                | Uppercase text                 | —                                                |
| `lowercase`                | Lowercase text                 | —                                                |
| `capitalize`               | Capitalize text                | `mode: first` (default) or `words`               |
| `replace`                  | Replace text                   | `search, replace` or inline `replace("_", "")`   |
| `limit`                    | Limit string length            | `length, end`                                    |
| `words`                    | Limit by word count            | `words, end`                                     |
| `markdown`                 | Convert markdown to HTML       | —                                                |
| `money`                    | Advanced currency              | `symbol, decimals, decimal_point, thousand_sep`  |
| `link`                     | Render value as a link         | `route, params, url, text, target, class, title` |
| `strip` / `html` / `plain` | Strip HTML tags → plain string | `allowed: '<p><br>'` (optional)                  |

#### Checkbox / Row Selection

Add a checkbox column by using the `checkbox` formatter. The formatter only renders the input;
selection state is owned by the component and is never stored in the row data.

```php
'columns' => [
    'select' => 'Select',
    'name' => 'Name',
    'email' => 'Email',
],
'formatters' => [
    'select' => 'checkbox',
],
```

The header checkbox selects the current page. After at least one row is selected, a banner offers
**Select all N matching** for the current search/filter, plus **Clear**. In all-matching mode,
individually unchecked rows are sent as exclusions instead of enumerating every key.

Listen to the selection event in a parent Livewire component:

```php
use Livewire\Attributes\On;

#[On('datatable-selection-changed')]
public function handleSelection(array $selection): void
{
    // $selection['keys']        Selected keys (include mode)
    // $selection['allMatching'] true when every matching row is selected
    // $selection['except']      Excluded keys (all-matching mode)
    // $selection['count']       Number of selected rows
}
```

By default the event payload contains keys only. Set `selection.payload` to `rows` or `both` to
include capped row values, or provide `selection.columns` to choose exactly which values are
exposed. Keys are normalized to strings. The checkbox column is automatically excluded from
sorting, searching, and exports. In all-matching mode `rows` is empty by design; use `context`
(search, filter, date) to query the selected records in the parent.

```php
'selection' => [
    'row_key' => 'uuid',          // optional; defaults to model key or "id"
    'payload' => 'both',          // keys, rows, or both
    'columns' => ['name', 'email'],
    'max_rows' => 100,
    'dispatch' => 'change',       // change or manual (Apply selection button)
    'clear_on_query_change' => true,
],
```

For API data sources, selection is keys-only for the current page; **Select all matching** is
available for model sources because it needs a database query.

#### Link Formatter

Render a column value as a clickable link, either to a named route (with parameters pulled from other columns) or to a custom/static URL.

##### Route with Column Parameters

```php
'formatters' => [
    'name' => [
        'type' => 'link',
        'options' => [
            'route' => 'users.show',       // named route
            'params' => ['id'],            // column names whose values fill the route params
            'target' => '_blank',          // optional
            'text' => 'View Profile',      // optional link label (defaults to the cell value)
            'class' => 'text-blue-600 hover:underline',
        ],
    ],
],
```

If the route parameter name differs from the column name, use an associative array:

```php
'params' => ['user' => 'id', 'slug' => 'slug'],   // route param "user" <- column "id"
```

##### Format the Link Label

Use `text_formatter` (or `text_formats`) to apply a formatter chain to the link text only. The
original cell value is still used to build the URL, so route parameters and URL placeholders stay
correct:

```php
'formatters' => [
    'name' => [
        'type' => 'link',
        'options' => [
            'route' => 'users.show',
            'params' => ['id'],
            'text_formatter' => 'replace("_", " ") and capitalize("words")',
        ],
    ],
],
```

For example, `john_doe` renders as a link labelled **John Doe** while the URL still uses the raw
`id`. A literal `text` option takes precedence over `text_formatter`.

##### Custom / Static URL

```php
'formatters' => [
    'name' => [
        'type' => 'link',
        'options' => [
            'url' => 'https://www.google.com/',   // static link
        ],
    ],
],
```

You can also inject column values into a URL using `{column}` placeholders:

```php
'formatters' => [
    'name' => [
        'type' => 'link',
        'options' => [
            'url' => '/users/{id}/edit',          // {id} replaced with the row's id
        ],
    ],
],
```

Generated links allow only `http`/`https` and relative URLs. Unsupported schemes are rendered as
plain text instead of a link.

##### Options Reference

| Option           | Description                                                                          |
| ---------------- | ------------------------------------------------------------------------------------ |
| `route`          | Named route to link to (e.g. `users.show`)                                           |
| `params`         | Route parameters as column names; numeric `['id']` or associative `['user' => 'id']` |
| `url`            | Custom/static URL, optionally with `{column}` placeholders                           |
| `text`           | Literal link label (defaults to the cell value)                                      |
| `text_formatter` | Formatter chain applied to the link label only (`text_formats` alias)                |
| `target`         | `_self` (default) or `_blank`                                                        |
| `class`          | CSS classes applied to the anchor                                                    |
| `title`          | `title` attribute for the anchor                                                     |

When exporting to Excel or PDF, link-formatted columns keep their original value (no URL).

#### Strip / HTML to String Formatter

Convert HTML content to plain string by stripping tags (replaces `{!! !!}` raw HTML with safe text):

```php
// Simple — strip all tags
'formatters' => [
    'description' => 'strip', // <b>Hello</b> → Hello
]

// Advanced — allow specific tags
'formatters' => [
    'content' => [
        'type' => 'strip',
        'options' => ['allowed' => '<p><br><b>']
    ],
]

// Aliases: 'strip', 'html', 'plain' all work the same
'formatters' => [
    'bio' => 'html', // <p>Hi</p> → Hi
]
```

## � Advanced Features

### Relationships

Display and sort data from related models using dot notation.

#### 1. Setup Model with Relationships

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $with = ['department', 'role'];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }
}
```

#### 2. Use Dot Notation in Columns

```php
'columns' => [
    'id' => 'ID',
    'name' => 'Name',
    'department.name' => 'Department',
    'role.name' => 'Role',
    'department.location' => 'Office',
]
```

DataTable automatically handles relationships and makes them sortable!

### Custom Query Scopes

Apply filters and constraints using Eloquent query scopes.

#### 1. Define Scope on Model

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;

class User extends Model
{
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function scopeFromDepartment(Builder $query, string $department): Builder
    {
        return $query->whereHas('department', fn ($q) => $q->where('name', $department));
    }
}
```

#### 2. Apply Scope to DataTable

```php
public function render()
{
    return view('livewire.users-table', [
        'model' => User::class,
        'scope' => 'active',  // Single scope
        'columns' => [...],
    ]);
}
```

#### 3. Apply Scope with Parameters

```php
public function render()
{
    return view('livewire.users-table', [
        'model' => User::class,
        'scope' => 'fromDepartment',
        'scopeParams' => ['Engineering'],
        'columns' => [...],
    ]);
}
```

### Custom Cell Templates

Create rich, interactive cell content with custom Blade templates.

#### 1. Define Custom Columns

```php
public function render()
{
    return view('livewire.users-table', [
        'model' => User::class,
        'columns' => [
            'id' => 'ID',
            'name' => 'Name',
            'status' => 'Status',
            'actions' => 'Actions'
        ],
        'customColumns' => [
            'status' => 'components.table.status-badge',
            'actions' => 'components.table.user-actions'
        ],
        'unsortable' => ['actions']
    ]);
}
```

#### 2. Create Custom Templates

**Status Badge** (`resources/views/components/table/status-badge.blade.php`):

```blade
@php
    $statusColors = [
        'active' => 'bg-green-100 text-green-800',
        'inactive' => 'bg-red-100 text-red-800',
        'pending' => 'bg-yellow-100 text-yellow-800'
    ];
    $colorClass = $statusColors[$value] ?? 'bg-gray-100 text-gray-800';
@endphp

<span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $colorClass }}">
    {{ ucfirst($value) }}
</span>
```

**Action Buttons** (`resources/views/components/table/user-actions.blade.php`):

```blade
<div class="flex items-center space-x-2">
    <button
        wire:click="$dispatch('user-edit', { id: {{ $item->id }} })"
        class="text-blue-600 hover:text-blue-800">
        Edit
    </button>
    <button
        wire:click="$dispatch('user-delete', { id: {{ $item->id }} })"
        wire:confirm="Delete this user?"
        class="text-red-600 hover:text-red-800">
        Delete
    </button>
</div>
```

#### 3. Handle Events in Component

```php
<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\On;

class UsersTable extends Component
{
    #[On('user-edit')]
    public function editUser($id)
    {
        $this->redirect(route('users.edit', $id));
    }

    #[On('user-delete')]
    public function deleteUser($id)
    {
        try {
            User::findOrFail($id)->delete();
            session()->flash('message', 'User deleted successfully!');
            // Refresh table after deletion
            $this->dispatch('reset-table');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to delete user.');
        }
    }

    #[On('user-update-status')]
    public function updateUserStatus($id)
    {
        try {
            $user = User::findOrFail($id);
            $user->update(['status' => $user->status === 'active' ? 'inactive' : 'active']);
            session()->flash('message', 'User status updated!');
            // Refresh table after status update
            $this->dispatch('reset-table');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to update user status.');
        }
    }

    public function render()
    {
        return view('livewire.users-table', [
            'model' => User::class,
            'columns' => [...],
            'customColumns' => [...],
        ]);
    }
}
```

**Available Variables in Custom Templates:**

- `$item` - Current model instance
- `$value` - Current column value

**Refresh Table After Actions:**

```php
// Dispatch event to refresh the table after modifications
$this->dispatch('reset-table');
```

### Default Sort Configuration

Customize the default sort field and direction.

```php
<livewire:livewire-datatable
    :model="User::class"
    :columns="[...]"
    defaultSortField="created_at"
    defaultSortDirection="desc" />
```

Works with relationships using dot notation:

```php
defaultSortField="department.name"
defaultSortDirection="asc"
```

### Advanced Dynamic Filtering

Filter data across multiple columns with an intuitive interface.

#### Enable/Disable Filtering

```php
// config/livewire-datatable.php
return [
    'advanced_filter' => true,  // Default: true
];
```

Override the setting for one table with the `features` mount parameter:

```blade
<livewire:livewire-datatable
    :model="User::class"
    :columns="$columns"
    :features="['advanced_filter' => false]" />
```

When disabled, the filter panel and trigger are hidden, and stored advanced filters are not
applied to the table or exports. The session data is preserved, so it is restored if the feature
is enabled again. Clear it explicitly with the filter's Reset action before disabling if you do
not want it restored later. The panel markup is in
`livewire-datatable::partials.advanced-filter`; its published override is
`resources/views/vendor/livewire-datatable/partials/advanced-filter.blade.php`.

#### How It Works

Users can:

- Click "Filter.." to add filter conditions
- Select columns to filter by
- Enter values for text/select columns; separate text values with a comma
- Use date boundaries for detected date columns
- Add multiple conditions (AND logic)
- Reset all filters at once

#### Custom Column Labels

Use the unified `HasDataTableFilters` trait on a model and return a map from database column names
to display labels. Unmapped columns keep their generated labels. Relation columns can be overridden
with dotted keys when the relation is included in the model's eager loads.

```php
use Developerawam\LivewireDatatable\Traits\HasDataTableFilters;
use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    use HasDataTableFilters;

    public function getDataTableFilterLabels(): array
    {
        return [
            'first_name' => 'Nama depan',
            'last_name' => 'Nama belakang',
            'profile.phone' => 'Nomor telepon',
        ];
    }
}
```

Only labels for columns already available to the advanced filter are applied. The underlying
column keys remain unchanged, so this affects the selector text only—not filtering or query behavior.

To hide columns from the advanced filter's column selector, return their keys from
`getDataTableFilterExcludedColumns()`. This only affects advanced filtering; it does not hide table
columns or affect sorting, searching, or exports.

```php
public function getDataTableFilterExcludedColumns(): array
{
    return ['user_name', 'internal_code'];
}
```

#### Relation-backed Select Filters

`HasDataTableFilters` can also define searchable selects for `BelongsTo` foreign-key columns. The
foreign key remains the filter column, while the related model's owner key is used as the option
value. Option labels and searchable fields come from the related model. Search results are loaded
from the server with a default limit of 10; configure `limit` per filter to change it. Related
model global scopes are preserved. An optional `scope` runs on the base model and limits the select
options to related foreign keys present in that scope's results; it is separate from the datatable
mount `scope` and `scopeParams`.

```php
use Developerawam\LivewireDatatable\Traits\HasDataTableFilters;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasDataTableFilters;

    protected $with = ['user'];

    public function getDataTableFilterLabels(): array
    {
        return [
            'user_id' => 'User',
        ];
    }

    public function getDataTableFilterSelects(): array
    {
        return [
            'user_id' => [
                'relation' => 'user',
                'option_label' => 'name',
                'search_columns' => ['name', 'email'],
                'multiple' => true,
                'limit' => 15,
                'scope' => 'nameOrder',
                'scope_params' => [],
            ],
        ];
    }

    public function getDataTableFilterExcludedColumns(): array
    {
        return ['user_name'];
    }
}
```

The configured relation must be a `BelongsTo` relationship whose foreign key matches the
configured filter column. Set `multiple` to `false` or omit it for a single choice. Multiple
selected IDs are combined with OR within that filter row; separate filter rows remain ANDed.
Selected options are validated against the related model before filtering, and the query uses
exact foreign-key matching rather than `LIKE`. `scope` must name a local scope on the base model;
pass any scope arguments as an ordered `scope_params` array. If no scope is configured, options
come from the related model under its global scopes. Text filters not configured here keep their
existing behavior.

The former `HasDataTableFilterLabels` and `HasDataTableFilterSelects` traits remain available for
backwards compatibility. New model integrations can use `HasDataTableFilters` for all three
methods: labels, select definitions, and excluded columns.

#### Date Column Range Inputs

When an advanced-filter row selects a detected `date`, `datetime`, `timestamp`, or `datetimetz`
column, it shows native **From** and **To** date inputs instead of a text field. Either boundary
can be left empty, but at least one must be provided. When both are set, the end date must be on
or after the start date. Both bounds are inclusive; use the same date for both to match one day.
Related date columns use the same relation-aware filtering as other advanced-filter columns.

These values are stored separately from text-filter values, persist with the advanced filter
session, and are included in table results and exports. This behavior is part of advanced filtering;
the separate calendar-button Date Range Filter remains independent.

#### Multiple Values in One Column

A single filter row supports multiple search terms separated by commas. Values within the same row
are combined with **OR**; separate filter rows remain combined with **AND**.

```text
Column: name
Value:  john, jane, budi
```

This matches rows where `name` contains `john`, `jane`, or `budi`. The input is trimmed and
normalized on apply, so `john, jane` and `john , jane` behave the same. The UI includes a short hint
and supports pressing **Enter** to apply the filter.

#### Customization

All filter elements have configurable CSS classes:

```php
// config/livewire-datatable.php
'theme' => [
    'filter_panel' => 'p-4 border-r border-gray-200',
    'filter_hint' => 'mb-2 text-xs text-gray-400',
    'filter_items' => 'space-y-3',
    'filter_input' => 'py-2.5 px-4 border-gray-200 rounded-lg',
    'filter_date_range' => 'gap-3 p-4',
    'filter_date_heading' => 'flex items-center gap-2',
    'filter_date_title' => 'text-sm font-semibold',
    'filter_date_description' => 'text-xs text-gray-500',
    'filter_date_fields' => 'gap-3',
    'filter_date_input' => 'rounded-md border-gray-200',
    'filter_add_button' => 'py-2 px-3 text-sm font-medium',
    'filter_reset_button' => 'py-2 px-3 text-sm font-medium',
    'filter_apply_button' => 'py-2 px-3 text-sm font-medium',
]
```

#### Session Persistence (Close ≠ Reset)

Advanced filter is now **session-based**: closing the panel (`X` / `closeFilter`) **does not reset** the filter. The filter remains active as a Laravel session per `model + columns + scope`, survives page reloads & navigation, and **global `search` + advanced filter are combined with `AND`**.

- `Filter` → Apply → `filterDataSearch=true` stored in `session('livewire-datatable:filter:{md5}')`
- `Close (X)` → only `filter=false` (panel hidden), `filterDataSearch` stays `true`
- `Search` → typing in the global search → `session('...:search')` updated, still AND-combined with the filter
- `Reset` → `clearFilterSession()` (clears `filter` & `search` session)

```php
// config/livewire-datatable.php
'session' => [
    'enabled' => env('DATATABLE_SESSION', true), // false = disable, closing panel resets again
],
```

```env
# .env
DATATABLE_SESSION=true   # false to disable (fallback to legacy behavior)
```

Manual clear: `session()->forget('livewire-datatable:filter:...')` — no need for `php artisan cache:clear` (session ≠ cache). The key is hashed from `model|json(columns)|scope`, so each table is isolated.

### Date Range Filter

Filter your data by date ranges with a dedicated modal for date/datetime/timestamp columns.

#### How It Works

1. Click the **calendar icon** button in the table controls toolbar
2. A modal opens with:
   - **Column selector** — auto-populated with all date/datetime/timestamp columns from the main table and relationships
   - **Start date** and **End date** inputs
3. Select a column, pick your date range, and click **Apply**
4. An active filter badge appears showing the current date range
5. Click the **&times;** on the badge to reset the filter

#### Features

- **Auto-detection**: Scans database schema for `date`, `datetime`, and `timestamp` column types
- **Relationship support**: Date columns on related models are automatically detected (e.g., `orders.created_at`)
- **Real-time validation**: End date must be >= start date; shows inline error messages
- **Export integration**: Active date filter is applied when exporting to Excel or PDF (filename gets `-date-filtered` suffix)
- **Compatible with advanced filters**: Works alongside the existing advanced filter system

#### Configuration

```php
// config/livewire-datatable.php
'date_filter' => [
    'enabled' => false,
],
```

The date range filter is enabled by default and can also be disabled for one table:

```blade
<livewire:livewire-datatable
    :model="User::class"
    :columns="$columns"
    :features="['date_range' => false]" />
```

The per-table `features` value overrides `date_filter.enabled`. Date range and `advanced_filter`
are independent; disabling one does not disable the other. The modal markup is in
`livewire-datatable::partials.date-range-filter`; its published override is
`resources/views/vendor/livewire-datatable/partials/date-range-filter.blade.php`.

#### Styling

The date filter uses the package's native CSS. Override its `date_filter_*` class keys in
`config/livewire-datatable.php` or through the component's `theme` parameter to add your own
framework or application classes.

### Row Numbering ("no" Column)

The "no" column provides sequential row numbering that works intelligently with sorting and pagination.

#### Behavior

- **Sequential numbering**: Always displays 1, 2, 3... regardless of sort order
- **Pagination-aware**: Continues numbering across pages (page 2 shows 11, 12, 13...)
- **Sort-independent**: Doesn't reverse or change based on sort direction
- **Consistent**: Maintains the same numbering regardless of active filters or searches

#### Example

```
Page 1 (perPage: 10):
No | Name              | Email
1  | John Doe         | john@example.com
2  | Jane Smith       | jane@example.com
...
10 | Mike Johnson     | mike@example.com

Page 2:
No | Name              | Email
11 | Sarah Williams   | sarah@example.com
12 | Tom Brown        | tom@example.com
```

Even when sorting by different columns, the "no" column always displays sequential numbering.

## 🌐 API Integration

The DataTable supports both Eloquent models and API endpoints for flexibility.

### Setup API DataTable

```php
<?php

namespace App\Livewire;

use Livewire\Component;

class TodoTableApi extends Component
{
    public function render()
    {
        $apiConfig = [
            'url' => url('/api/todos'),
            'headers' => ['Accept' => 'application/json'],
            'data_key' => 'data',           // Where to find items
            'total_key' => 'total',         // Where to find total count
            'search_param' => 'search',
            'sort_param' => 'sort',
            'sort_direction_param' => 'direction',
            'per_page_param' => 'per_page',
            'page_param' => 'page',
        ];

        return view('livewire.todo-table-api', [
            'apiConfig' => $apiConfig,
            'columns' => ['id' => 'ID', 'title' => 'Title'],
            'searchable' => ['title'],
        ]);
    }
}
```

### API View

```blade
<div>
    <livewire:livewire-datatable
        :api-config="$apiConfig"
        :columns="$columns"
        :searchable="$searchable" />
</div>
```

### Required Response Format

Your API must return:

```json
{
  "data": [{ "id": 1, "title": "Task", "created_at": "2025-01-27T10:00:00Z" }],
  "total": 100,
  "per_page": 10,
  "current_page": 1,
  "last_page": 10,
  "from": 1,
  "to": 10
}
```

### API Query Parameters

DataTable sends these parameters:

```
GET /api/todos?search=keyword&sort=title&direction=asc&per_page=10&page=1
```

### Custom API Configuration

```php
$apiConfig = [
    'url' => url('/api/todos'),
    'method' => 'GET',
    'headers' => [
        'Authorization' => 'Bearer ' . $token,
        'Accept' => 'application/json',
    ],
    'query_params' => ['status' => 'active'],
    'response_key' => 'data.todos',  // For nested responses
];
```

## 📤 Exporting Data

Export your DataTable data to Excel and PDF formats.

### Export Features

- Export to Excel (`.xlsx`) and PDF
- Custom column selection via interactive modal
- Per-export paper size (A4, Letter, Legal) and orientation (Portrait, Landscape)
- Excel exports all matching records; PDF exports are limited to 5,000 rows by default
- Configure `export.max_pdf_rows` to adjust the PDF row limit
- Respects active search filters
- Respects active date range filter
- Maintains data formatting (dates, currency, etc.)
- Converts HTML-rich values to plain text in Excel and PDF exports (tags removed, entities decoded)
- Conditional row highlighting based on raw row values (Excel and PDF)
- Automatically excludes action columns
- Responsive UI with dark mode support

### HTML Content

Values containing HTML (for example from a rich text editor) are converted to plain text during
Excel and PDF exports. Tags are removed, entities decoded, and block/line-break tags replaced with spaces.

```html
<p>Hello <strong>World</strong></p>
```

Exports as:

```text
Hello World
```

This applies to both model and API data sources in both export formats.

### Conditional Row Highlighting

Use `exportRowConditions` to define conditions and `exportRowStyles` to define the row background.
This is export-only, uses raw row values, and applies to both Excel and PDF.

```php
return view('livewire.users-table', [
    'exportRowConditions' => [
        'danger' => [
            'match' => 'any', // any = OR, all = AND
            'rules' => [
                ['column' => 'price', 'operator' => '>', 'value' => 100],
                ['column' => 'defect', 'operator' => '=', 'value' => 'yes'],
            ],
        ],
    ],
    'exportRowStyles' => [
        'danger' => ['background' => '#FFC7CE'],
    ],
]);
```

Use the same parameters on the component:

```blade
<livewire:livewire-datatable
    :model="User::class"
    :columns="$columns"
    :exportRowConditions="$exportRowConditions"
    :exportRowStyles="$exportRowStyles" />
```

For a single rule group, the shorter form also works:

```php
'exportRowConditions' => [
    'match' => 'any',
    'rules' => [
        ['column' => 'price', 'operator' => '>', 'value' => 100],
        ['column' => 'defect', 'operator' => '=', 'value' => 'yes'],
    ],
],
'exportRowStyles' => [
    'background' => '#FFC7CE',
],
```

Supported operators: `=`, `!=`, `>`, `>=`, `<`, `<=`, `contains`, `not_contains`,
`starts_with`, `ends_with`, `in`, `not_in`, `between`, `not_between`, `empty`,
`not_empty`, `null`, and `not_null`.

Rules in one group are combined with `match` (`any` for OR, `all` for AND). If several
groups match the same row, the first matching group wins. Colors accept hex values such
as `#FFC7CE`, `#F00`, or `FFFFC7CE`.

### Configuration

```php
// config/livewire-datatable.php
'export' => [
    'enabled' => true,
    'types' => ['excel', 'pdf'],
    'orientation' => 'portrait',
    'paper_size' => 'a4',
    'exclude_columns' => [],       // exact keys, e.g. ['secret_token', 'user.password']
    'exclude_patterns' => ['*_id'], // wildcard via Str::is(), e.g. hides user_id, department.user_id
    'row_conditions' => [],        // export-only conditional row highlighting
    'row_styles' => [],            // background colors keyed by condition group or flat
];
```

**Exclude behavior (export only, table display unaffected):**

- Default exact: `id`, `updated_at`, `deleted_at`, `password`, `remember_token` (always excluded)
- `exclude_columns` (config) + `excludeColumns` mount param: exact match with dot notation (merged)
- `exclude_patterns` (config, default `['*_id']`): `Str::is()` wildcard — automatically hides all `*_id` columns from custom export modal and file exports
- Mount param `:excludeColumns="['api_token']"` is merged (not replace) with defaults

```php
// Mount — only affects export
<livewire:livewire-datatable
    :model="User::class"
    :columns="$columns"
    :excludeColumns="['secret_token', 'department.internal_code']" />

// Component
return view('livewire.users-table', [
    'model' => User::class,
    'columns' => [...],
    'excludeColumns' => ['secret_token'],
]);
```

### How to Use

1. Click the "Export" dropdown in the controls
2. Select "Export Excel" or "Export PDF"
3. File downloads automatically

### Example with Custom Options

```php
'export' => [
    'enabled' => true,
    'types' => ['excel', 'pdf'],
    'orientation' => 'landscape',
    'paper_size' => 'a4',
    'dropdown' => [
        'position' => 'top',
        'trigger_text' => 'Download',
    ],
],
```

### Custom Export (Column Selection)

Choose exactly which columns to export and configure PDF output settings per-export.

#### How to Use

1. Click the **Export** dropdown in the table controls
2. Select **Custom Export** from the dropdown
3. A modal opens showing all available columns grouped by table
4. Select/deselect columns using checkboxes or the **Select All** / **Deselect All** buttons
5. Choose export type: **Excel** or **PDF**
6. For PDF: optionally choose **Paper Size** (A4, Letter, Legal) and **Orientation** (Portrait, Landscape)
7. Click **Export** — file downloads automatically

#### Enable or Disable Custom Export

Custom Export is enabled by default. Change the global default in `config/livewire-datatable.php`:

```php
'export' => [
    'features' => [
        'custom_export' => false,
    ],
],
```

Override the feature for an individual table with the `features` mount parameter:

```blade
<livewire:livewire-datatable
    :model="User::class"
    :columns="$columns"
    :features="['custom_export' => false]" />
```

The per-table value overrides the config default. Disabling `custom_export` hides and disables
the column-selection modal without disabling standard Excel/PDF export. The modal markup lives
in `livewire-datatable::partials.custom-export`; its published override is
`resources/views/vendor/livewire-datatable/partials/custom-export.blade.php`.

#### Smart Column Detection

The custom export modal automatically lists columns from:

- The main table's `$columns` definition
- All eager-loaded relationships (`$with` on the model)

Internal fields are excluded automatically: `id`, `updated_at`, `deleted_at`, `password`, `remember_token`.

#### Configuration

All custom export modal elements are themeable via `config/livewire-datatable.php`:

```php
'theme' => [
    'custom_export_modal' => 'relative max-w-3xl w-full mx-4 bg-white dark:bg-gray-800 rounded-sm shadow-xl',
    'custom_export_header' => 'flex items-center justify-between px-6 py-4 border-b',
    'custom_export_title' => 'text-lg font-semibold text-gray-900 dark:text-white',
    'custom_export_close' => 'inline-flex items-center text-sm font-medium text-gray-800 cursor-pointer',
    'custom_export_body' => 'px-6 py-4 max-h-96 overflow-y-auto',
    'custom_export_select_all' => 'flex gap-3 mb-4',
    'custom_export_select_all_btn' => 'text-sm font-medium text-blue-600 hover:text-blue-800 cursor-pointer',
    'custom_export_deselect_all_btn' => 'text-sm font-medium text-gray-600 hover:text-gray-800 cursor-pointer',
    'custom_export_columns' => 'space-y-4',
    'custom_export_group' => '',
    'custom_export_group_title' => 'text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2',
    'custom_export_group_columns' => 'grid grid-cols-2 sm:grid-cols-3 gap-2',
    'custom_export_label' => 'inline-flex items-center gap-2 text-sm text-gray-700 cursor-pointer',
    'custom_export_checkbox' => 'rounded-sm border-gray-300 text-blue-600 focus:ring-blue-500',
    'custom_export_footer' => 'flex items-center justify-between px-6 py-4 border-t',
    'custom_export_type_wrapper' => 'flex items-center gap-2',
    'custom_export_type_label' => 'text-sm text-gray-600',
    'custom_export_type_select' => 'py-1.5 px-3 block border border-gray-300 rounded-sm text-sm w-25',
    'custom_export_actions' => 'flex items-center gap-2',
    'custom_export_cancel' => 'py-2 px-4 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-sm',
    'custom_export_submit' => 'py-2 px-4 text-sm font-medium text-white bg-blue-600 rounded-sm hover:bg-blue-700 disabled:opacity-50',
],
```

The native stylesheet provides light and dark palettes; dark mode activates under a `.dark` ancestor.

## 🎨 Customization

### Native CSS

The component renders one native Blade layout and uses semantic `lwd-*` selectors. Import the
package stylesheet once in `resources/css/app.css`:

```css
@import "../../vendor/developerawam/livewire-datatable/resources/css/livewire-datatable.css";
```

Tailwind, Bootstrap, and other frameworks are optional. Their classes can be appended with
`theme` overrides, and application CSS can target the `lwd-*` selectors or the existing
`data-class` attributes. The stylesheet is in the CSS `components` layer so framework utility
classes can override its defaults.

The primary colors can be changed without a framework:

```css
.lwd-wrapper {
  --lwd-accent: #0f766e;
  --lwd-border: #d4d4d8;
}
```

### Theme Class Overrides

Customize the default appearance via `config/livewire-datatable.php`.

#### Quick Example

```php
'theme' => [
    'table' => 'table table-hover',
    'th' => 'text-start',
    'td' => 'py-3',
    'tr' => 'custom-row',
]
```

#### Per-Column Styling

Style specific columns using column keys:

```php
'theme' => [
    'td_id' => 'font-monospace',
    'td_email' => 'text-primary',
    'td_status' => 'text-center',
    'td_actions' => 'text-end',
]
```

### Dynamic CSS Classes

Every element in the DataTable is fully configurable via CSS classes. All elements have `data-class` attributes for easy debugging.

#### Component-Level Overrides

Override theme for specific tables:

```php
public function render()
{
    return view('livewire.users-table', [
        'model' => User::class,
        'columns' => ['id' => 'ID', 'name' => 'Name'],
        'theme' => [
            'table' => 'table table-hover',
            'tr' => 'custom-row',
            'td_id' => 'font-monospace',
        ]
    ]);
}
```

Use in view:

```blade
<livewire:livewire-datatable
    :model="$model"
    :columns="$columns"
    :theme="$theme" />
```

### Dark Mode Support

Native dark mode styles are enabled when a `dark` ancestor is present:

```html
<html class="dark">
  <!-- Your app -->
</html>
```

Or use dynamic switching:

```js
document.documentElement.classList.toggle("dark");
```

### Debugging Style Issues

Each element has a `data-class` attribute showing which config key controls it. Inspect in browser to find the right configuration option.

### Pagination Options

Customize pagination behavior and options.

#### Per-Page Options

Configure available per-page choices:

```php
// config/livewire-datatable.php
'per_page_options' => [10, 25, 50, 100, 'all']
```

The `'all'` option allows users to display all records at once.

#### Default Per Page

Set the initial value globally:

```php
// config/livewire-datatable.php
'per_page' => env('DATATABLE_PER_PAGE', 10),
```

Or override it per component:

```blade
<livewire:livewire-datatable
    :model="$model"
    :columns="$columns"
    :perPage="25" />
```

`perPage` accepts a positive integer or `'all'`. If the value is not listed in `per_page_options`, it is automatically added to the selector.

### Schema Cache

Optimize production performance by caching schema introspection (`Schema::getColumnListing` / `getColumnType`).

The datatable introspects the database to auto-detect filterable, exportable, and date-filterable columns (including relations via `$with`). Without caching this triggers 100+ `information_schema` queries per request.

#### How It Works

- Results are cached per-table with `Cache::remember()` (key `livewire-datatable:schema:{table}:columns`)
- In-memory static cache avoids duplicate lookups within the same request
- TTL is configurable and defaults to **3600 seconds (1 hour)**

#### Configuration

```php
// config/livewire-datatable.php
'schema_cache_ttl' => env('DATATABLE_SCHEMA_CACHE_TTL', 3600),
```

```env
# .env
DATATABLE_SCHEMA_CACHE_TTL=3600  # 0 = disable caching (always hit DB)
```

#### When to Clear

Clear after migrations that add/rename/drop columns:

```bash
php artisan cache:forget livewire-datatable:schema:users:columns
# or programmatically
\Developerawam\LivewireDatatable\Components\DataTable::clearSchemaCache('users');
\Developerawam\LivewireDatatable\Components\DataTable::clearSchemaCache(); # future: flush all
```

> **Tip:** In local development set `DATATABLE_SCHEMA_CACHE_TTL=0` to always reflect fresh schema, in production keep `3600` or higher.

## 📝 Complete Example

Here's a comprehensive example with multiple features:
'export_dropdown_arrow' => '-mr-1 ml-2 h-5 w-5',
'export_button' => 'px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 rounded-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 dark:focus:ring-offset-gray-800',

        // Table structure
        'table_wrapper' => 'overflow-x-auto border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow',
        'table' => 'min-w-full divide-y divide-gray-200 dark:divide-gray-700',

        // Table headers
        'thead' => '',
        'thead_row' => '',
        'th' => 'px-6 py-3 bg-gray-50 dark:bg-gray-700/50 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider',
        'th_sort_button' => 'group inline-flex items-center gap-x-2 hover:text-gray-700 dark:hover:text-gray-200',
        'th_sort_icon_wrapper' => 'inline-flex rounded p-1 transition',
        'th_sort_icon_active' => 'size-4 text-blue-500',
        'th_sort_icon_inactive' => 'size-4 text-gray-400 dark:text-gray-500 group-hover:text-gray-700 dark:group-hover:text-gray-200',
        'th_text' => 'text-gray-700 dark:text-gray-200 capitalize',

        // Table body
        'tbody' => 'divide-y divide-gray-200 dark:divide-gray-700',
        'tr' => 'hover:bg-gray-50 dark:hover:bg-gray-700/25 transition',
        'td' => 'px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-200',

        // Empty state
        'empty_wrapper' => 'px-6 py-8 text-center',
        'empty_content' => 'flex flex-col items-center justify-center',
        'empty_icon' => 'size-16 text-gray-400 dark:text-gray-500 mb-2',
        'empty_text' => 'text-gray-500 dark:text-gray-400 text-sm font-medium',

        // Pagination
        'pagination_wrapper' => 'p-4',

        // Column-specific styling (optional)
        // 'td_id' => 'font-mono text-gray-500 text-xs',
        // 'td_email' => 'font-medium text-blue-600',
        // 'td_status' => 'text-center font-semibold',
        // 'td_actions' => 'text-right space-x-2',
    ]

];

````

## 📝 Complete Example

Here's a comprehensive example with multiple features:

```php
<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\On;

class AdvancedUsersTable extends Component
{
    #[On('user-edit')]
    public function editUser($id)
    {
        $this->redirect(route('users.edit', $id));
    }

    #[On('user-delete')]
    public function deleteUser($id)
    {
        try {
            User::findOrFail($id)->delete();
            session()->flash('message', 'User deleted!');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to delete user.');
        }
    }

    public function render()
    {
        return view('livewire.advanced-users-table', [
            'model' => User::class,
            'scope' => 'active',
            'columns' => [
                'id' => 'ID',
                'name' => 'Name',
                'email' => 'Email',
                'department.name' => 'Department',
                'role.name' => 'Role',
                'status' => 'Status',
                'created_at' => 'Joined',
                'actions' => 'Actions'
            ],
            'searchable' => ['name', 'email'],
            'unsortable' => ['actions'],
            'customColumns' => [
                'status' => 'components.table.status-badge',
                'actions' => 'components.table.user-actions'
            ],
            'defaultSortField' => 'created_at',
            'defaultSortDirection' => 'desc',
        ]);
    }
}
````

## ✅ API Reference

Quick reference of all available parameters:

| Parameter              | Type        | Description                                                  |
| ---------------------- | ----------- | ------------------------------------------------------------ |
| `model`                | string      | Eloquent model class                                         |
| `columns`              | array       | Field names and labels                                       |
| `searchable`           | array       | Searchable field names                                       |
| `unsortable`           | array       | Non-sortable field names                                     |
| `customColumns`        | array       | Custom template paths                                        |
| `formatters`           | array       | Value formatters                                             |
| `rowKey`               | string      | Stable row identifier (defaults to model key or `id`)        |
| `scope`                | string      | Query scope name                                             |
| `scopeParams`          | array       | Query scope parameters                                       |
| `defaultSortField`     | string      | Initial sort field                                           |
| `defaultSortDirection` | string      | 'asc' or 'desc'                                              |
| `search`               | string      | Initial table search (mount only, auto-applied)              |
| `perPage`              | int\|string | Initial rows per page (defaults to config `per_page`)        |
| `theme`                | array       | CSS class overrides                                          |
| `apiConfig`            | array       | API configuration                                            |
| `excludeColumns`       | array       | Export-only exclude (dot-notation exact, merged with config) |
| `exportRowConditions`  | array       | Export-only row highlight conditions                         |
| `exportRowStyles`      | array       | Export-only row highlight background colors                  |

## 🧪 Testing

The package includes a Pest 4 feature test suite covering model/API data sources, rendering, formatters, advanced filters, date range filters, filter selects, row selection, Excel/PDF exports, lifecycle validation, and package integration.

| Metric           | Status                            |
| ---------------- | --------------------------------- |
| Test suite       | **184 passed** (1,036 assertions) |
| Coverage         | **97.3%**                         |
| Required minimum | **80%**                           |

Run the test suite locally:

```bash
composer test
```

Run tests with coverage and enforce the minimum threshold:

```bash
composer test-coverage
```

## 🤖 AI Skill for Agents (Laravel Boost & Opencode)

This package ships an **AI skill** for Laravel Boost and OpenCode at `resources/boost/skills/livewire-datatable/SKILL.md` (auto-discovered via `resources/boost/skills`).

After `composer require developerawam/livewire-datatable`:

```bash
php artisan boost:list-skills
# livewire-datatable | developerawam/livewire-datatable
```

Install or sync the skill to your agent's skills directory (GitHub Copilot, Claude Code, Codex, Cursor, OpenCode, etc.):

```bash
php artisan boost:install --skills
# or, when Boost is already configured
php artisan boost:update
```

The skill triggers when you mention `livewire-datatable`, DataTable, server-side search/sort/pagination, advanced/date filters, relation-backed filter selects, row selection/checkbox events, custom export, Excel/PDF export, row highlighting, native `lwd-*` styling/theme overrides, schema cache, or responsive cards. It documents installation/config, all component props, formatters, filtering model traits, selection payloads, export options, API data sources, styling, and Pest testing.

For local development in this repository, the same skill is also available at `.agents/skills/livewire-datatable/SKILL.md` (OpenCode), `.ai/skills/livewire-datatable/SKILL.md` (Boost user skills), and `.github/skills/livewire-datatable/SKILL.md` (Copilot/Boost agent sync).

## ⬆️ Upgrading

### From v2.x to v3.0.0

v3.0.0 replaces the Tailwind and Bootstrap template system with a single framework-independent native layout and stylesheet. Models, columns, formatters, filters, scopes, row selection, and export APIs remain compatible, but published configuration and views from v2 need to be updated.

#### Requirements

v3.0.0 requires:

- **PHP**: ^8.2
- **Laravel**: ^12.0 || ^13.0
- **Livewire**: ^4.0
- **CSS Framework**: None required

If you are upgrading from an older v2 release, ensure your application meets these requirements before installing v3.0.0.

#### 1. Update the package

```bash
composer require developerawam/livewire-datatable:^3.0 --with-dependencies
```

#### 2. Import the native stylesheet

Add the package stylesheet to your application CSS:

```css
/* resources/css/app.css */
@import "../../vendor/developerawam/livewire-datatable/resources/css/livewire-datatable.css";
```

Then rebuild your assets:

```bash
npm run build
```

Tailwind, Bootstrap, and other CSS frameworks are now optional. If you previously added the package's Blade views to Tailwind's `content` config or `@source`, you can remove that entry.

#### 3. Remove the old template configuration

The following v2 options are no longer used and can be removed:

- `template` in `config/livewire-datatable.php`
- `DATATABLE_TEMPLATE` in `.env`
- `bootstrap_theme` in `config/livewire-datatable.php`
- The `livewire-datatable::templates.tailwind` / `templates.bootstrap` views

#### 4. Refresh published configuration

If you published `config/livewire-datatable.php` in v2, it contains Tailwind utility classes in `theme` and a separate `bootstrap_theme`. In v3 those values are appended to the native `lwd-*` classes and can override the new native styles.

Back up your config, republish the v3 defaults, and reapply only your intentional customizations:

```bash
cp config/livewire-datatable.php config/livewire-datatable.php.bak
php artisan vendor:publish --tag=livewire-datatable-config --force
php artisan config:clear
```

Then restore your custom values from `config/livewire-datatable.php.bak` (for example `schema_cache_ttl`, `session`, `per_page`, and intentional `theme` classes).

If you prefer to patch the file manually, remove `template`, `bootstrap_theme`, and the old framework utility defaults from `theme`, then keep only your custom class overrides. The v3 defaults leave `theme` values empty because styles come from the native stylesheet.

Key v3 configuration options include:

```php
'responsive' => [
    'mode' => 'scroll', // 'scroll' or 'cards'
],

'advanced_filter' => true,

'date_filter' => [
    'enabled' => true,
],

'export' => [
    // ...
    'features' => [
        'custom_export' => true,
    ],
    'max_pdf_rows' => env('DATATABLE_PDF_MAX_ROWS', 5000),
],
```

#### 5. Update published views (if applicable)

If you ran `vendor:publish --tag=livewire-datatable-views`, old v2 templates and partials can shadow the new v3 markup. Back up your overrides, then republish or merge your customizations:

```bash
cp -R resources/views/vendor/livewire-datatable resources/views/vendor/livewire-datatable.bak
php artisan vendor:publish --tag=livewire-datatable-views --force
```

If you never customized the package views, you can delete the published view directory instead of republishing it.

The v3 layout lives at `templates/native/datatable.blade.php`, with dedicated partials:

- `partials/advanced-filter.blade.php`
- `partials/date-range-filter.blade.php`
- `partials/custom-export.blade.php`

#### 6. Review styling and behavior changes

- **Class output:** `getClass('table')` now always includes the semantic `lwd-*` class and then appends your configured class. Update custom CSS or view overrides that expect the exact v2 return value.
- **Theme overrides:** Existing `theme` keys are retained, and custom classes are appended to native classes. `bootstrap_theme` is no longer read; move any intentional Bootstrap classes into `theme`.
- **Feature flags:** Use `advanced_filter` for advanced filtering and `date_filter.enabled` for the date range filter. Both are enabled by default. For per-table overrides, use the `features` mount parameter (`advanced_filter`, `date_range`, `custom_export`) or `responsive-mode="cards"`.
- **Responsive mode:** Defaults to horizontal scrolling (`scroll`). Card rows below 640px are opt-in via `responsive.mode` or the component's `responsive-mode` parameter.
- **PDF export limit:** PDF exports are now capped at 5,000 rows by default. Adjust `export.max_pdf_rows` / `DATATABLE_PDF_MAX_ROWS` or filter the records before exporting.
- **Link formatter:** Only relative URLs and `http` / `https` URLs are accepted. Unsafe schemes such as `javascript:` and `data:` are rendered as escaped plain text.
- **Filter model traits:** Existing `HasDataTableFilterLabels` and `HasDataTableFilterSelects` traits still work. New integrations can use `HasDataTableFilters` for labels, relation-backed selects, and excluded filter columns in one trait.

#### 7. Clear caches and verify

```bash
php artisan optimize:clear
npm run build
```

Verify that a table renders with the native styles, the filter/date/export modals open correctly, and exports still work. If you have custom CSS targeting Tailwind utility classes from v2, update it to target the native `lwd-*` classes shown in the [Native CSS](#native-css) section.

## ❓ Troubleshooting

### Common Issues

**Search not working on relationships**

Ensure the relationship is eager loaded in your model using `$with`:

```php
protected $with = ['department', 'role'];
```

**Custom columns not displaying**

- Verify the view file exists at the specified path
- Check that the view receives `$item` and `$value` variables

**Styles not applying**

- Verify the package stylesheet is imported from `resources/css/app.css`
- Check custom `theme` classes and CSS selectors against the rendered `data-class` attributes

**Export not working**

- Verify export is enabled in config
- Check that required packages are installed

**Schema changes not showing (new columns missing in filter/export)**

- Schema is cached for `DATATABLE_SCHEMA_CACHE_TTL` seconds (default `3600`). Run `php artisan cache:clear` or `DataTable::clearSchemaCache('table_name')` after migrations, or set `DATATABLE_SCHEMA_CACHE_TTL=0` in local `.env`.

### Getting Help

1. Check [GitHub issues](https://github.com/restu-lomboe/livewire-datatable/issues)
2. Review the examples in this documentation
3. Inspect browser console for errors

## 💝 Support

If this package has helped your project, consider supporting its continued development:

[![Donate on Saweria](https://img.shields.io/badge/Donate-Saweria-orange)](https://saweria.co/developerawam)

## 🔒 Security

Please report security vulnerabilities to info@developerawam.com instead of using the public issue tracker.

## 👥 Credits

- [Developer Awam](https://github.com/developerawam) - Package Author
- [Restu](https://github.com/restu-lomboe) - Lead Developer

## 📄 License

Licensed under the MIT License - see [LICENSE.md](LICENSE.md) for details.

---

**Ready to build amazing DataTables?** [Get started now](#-quick-start) and transform your Laravel applications with beautiful, interactive tables!
