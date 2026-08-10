# Third-party notices

This repository bundles the components listed below. They are **not** covered
by the repository's [LICENSE](LICENSE) and are not the copyright holder's work.
Each remains governed by its own licence, and each of those licences permits
uses that the repository licence does not.

Their copyright notices must be retained in any permitted use of this project.

---

## Black Dashboard

The visual theme: layout, colours, cards, sidebar, and the compiled stylesheet
the application is built on.

| | |
|---|---|
| Version | 1.0.1 |
| Author | Creative Tim |
| Home | https://www.creative-tim.com/product/black-dashboard |
| Licence | MIT |
| Licence text | [`web/theme/LICENSE.md`](web/theme/LICENSE.md) |

Bundled at:

- `web/public/assets/css/black-dashboard.css` and `.min.css`
- `web/public/assets/css/nucleo-icons.css`
- `web/public/assets/css/theme-extras.css`
- `web/public/assets/js/black-dashboard.js` and `.min.js`
- `web/public/assets/fonts/nucleo.*`
- `web/public/assets/img/*`
- `web/theme/scss/**`, `web/theme/gulpfile.js`, `web/theme/package.json`

`web/public/assets/js/dashboard-charts.js` is derived from the theme's demo
script and is therefore also MIT, notwithstanding this project's own changes to
it.

The Nucleo icon font ships with the theme and is redistributed under the
theme's licence. The wider Nucleo icon library is a separate commercial product
and is not included here.

---

## Bootstrap

| | |
|---|---|
| Version | 4.3.1 |
| Copyright | 2011–2019 The Bootstrap Authors, Twitter, Inc. |
| Home | https://getbootstrap.com |
| Licence | MIT |

Bundled at `web/public/assets/js/core/bootstrap.min.js`, and compiled into the
theme stylesheet from `web/theme/scss/black-dashboard/bootstrap/**`.

---

## jQuery

| | |
|---|---|
| Version | 3.2.1 |
| Copyright | JS Foundation and other contributors |
| Home | https://jquery.com |
| Licence | MIT |

Bundled at `web/public/assets/js/core/jquery.min.js`.

---

## Popper.js

| | |
|---|---|
| Copyright | Federico Zivolo and contributors |
| Home | https://popper.js.org |
| Licence | MIT |

Bundled at `web/public/assets/js/core/popper.min.js`.

---

## Chart.js

| | |
|---|---|
| Version | 2.7.1 |
| Copyright | 2017 Nick Downie / Chart.js contributors |
| Home | https://www.chartjs.org |
| Licence | MIT |

Bundled at `web/public/assets/js/plugins/chartjs.min.js`.

---

## perfect-scrollbar (jQuery build)

| | |
|---|---|
| Version | 1.4.0 |
| Copyright | 2018 Hyunje Jun and contributors |
| Home | https://github.com/mdbootstrap/perfect-scrollbar |
| Licence | MIT |

Bundled at `web/public/assets/js/plugins/perfect-scrollbar.jquery.min.js`.

---

## Bootstrap Notify

| | |
|---|---|
| Version | 3.1.5 |
| Copyright | Robert McIntosh |
| Home | https://github.com/mouse0270/bootstrap-notify |
| Licence | MIT |

Bundled at `web/public/assets/js/plugins/bootstrap-notify.js`.

---

## Loaded from a CDN, not bundled

The login and change-password pages reference these at run time. They are not
redistributed by this repository, but they are worth knowing about because they
mean those two pages contact third-party hosts:

| Resource | Host |
|---|---|
| Bootstrap 4.5.2 CSS and JS | `maxcdn.bootstrapcdn.com` |
| jQuery 3.5.1 | `ajax.googleapis.com` |
| Popper.js 1.16.0 | `cdnjs.cloudflare.com` |
| Font Awesome 4.7 / 5.7 | `cdnjs.cloudflare.com`, `use.fontawesome.com` |
| Poppins and Cookie web fonts | `fonts.googleapis.com` |

For an installation that must not reach the public internet, vendor these
locally and change the `<link>` and `<script>` tags on
`web/public/index.php` and `web/public/change-password.php`.

---

## The MIT licence

Every component above is MIT licensed. Its full text, as it applies to each:

```
Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
```
