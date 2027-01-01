# Changelog — qtype_netlab

## 0.9.0 - 2027-01-01 (stable)
- New option *Lab Tutor hints* of a question: with the plugin `local_labtutor` 0.8.0 or later installed and switched on, students can ask for hints on that question, also in a quiz. Off by default. The option is kept in Moodle XML and in backups.

## 0.8.0 - 2026-12-28 (stable)
- New setting **Use the connection key of CodeLab** (off by default): exam mode uses the hosted runner whose connection key is set in `tiny_codelab`, without a URL and secret of its own. The URL and secret of this plugin come first when they are set.
- Fixed: exam mode on CodeLab Cloud. The service finds the customer by the site in the connection key, and this plugin sent an identifier made from the address of the Moodle site, so the requests were refused and the results of the browser were used.

## 0.7.1 - 2026-12-27 (stable)
- The optional server-side check of dynamic tests works with CodeLab Runner 0.45.0, the first with `POST /netlab/grade`.
- Fixed: requests to the runner carry the short site identifier (as in `tiny_codelab`), so runners with a secret for each site and CodeLab Cloud accept them.
- Fixed: an answer that cannot be sent to the runner (larger than 2 MB, or with numbers JSON cannot write) fails its dynamic checks instead of falling back to the results of the browser.
- A kind of check the runner does not know yet keeps the result of the browser.

## 0.7.0 - 2026-12-27 (stable)
- Fixed: unchecking `allowtopologyedit` now uses `lockTopology` instead of `readOnly`, so students can still configure devices and submit answers while being prevented from adding/deleting devices and cables.
- Fixed: quiz review/feedback now displays server-verified results from `verifier::verify_and_grade()`.
- Performance: converted all 4 AMD modules (`attempt`, `form_presets`, `test_builder`, `activity_wizard`) to `-lazy` (removing ~37.6 KB from Moodle `first.js`) and debounced grading during attempts with synchronous flush on submit.
- Teacher UX: grouped the 69 presets in `edit_netlab_form.php`, added server-side JSON validation for `initialtopology` and `gradingtests`, and added a *Test grading* preview button in the visual Test Builder.
- Optional exam mode: added CodeLab Runner integration (`settings.php`, `db/caches.php`, `classes/local/runner.php`) for deterministic server-side verification of dynamic simulation checks (`POST /netlab/grade`), with Privacy API declaration and PHPUnit tests.
- Requires `filter_netlab` 0.22.0.

## 0.6.2 - 2026-12-24 (stable)
- Fixed: images in hints and in the feedback are shown to the student.

## 0.6.1 - 2026-12-24 (stable)
- Fixed: hints are saved, and the edit form shows the saved feedback and hints again.

## 0.6.0 - 2026-12-13 (stable)

- Activity wizard on the question editing form, above the Starting topology field: step 1 builds the starting topology on the canvas (changes are written to the field, or start again from the selected preset), step 2 lists devices and cables with check boxes to lock them (students cannot move, delete or rewire locked parts), step 3 shows the weight of every grading test with its share of the grade and the total. The plain fields stay available. Needs filter_netlab 0.21.0, where a locked device also keeps its configuration (CLI and Config tab).

## 0.5.2 - 2026-12-10 (stable)

- The labels of the starting grading tests, filled in when the teacher chooses a topology preset, come from the language files (en, sr_lt, sr_cr) instead of the JavaScript source (reviewer issue: hard-coded language strings).

## 0.5.1 - 2026-12-06 (stable)
- Fixed the `examples/rm-3` question bank so no question awards marks before the student has done something.

## 0.5.0 - 2026-12-05 (stable)
- 39 new starting labs with their tests filled in, 69 in all, and 22 new check types, 50 in all (subnet plan, cabling, services, virtualization and security). Needs filter_netlab 0.5.0.
- A bank of 34 questions in Serbian for the third year curriculum of computer networks in examples/rm-3 (Moodle XML).
- Fixed: Moodle XML export and import of NetLab questions, loading of the combined feedback, the has link check, and the DHCP check over Wi-Fi.
- Fixed: technical words that were written in Cyrillic letters in the Serbian Cyrillic texts.

## 0.4.5 - 2026-12-05 (stable)
- New question type icon (a network), different from LogicLab and ElectroLab.

## 0.4.4 - 2026-12-02 (stable)
- Eight new starting labs with their tests filled in (EIGRP, standard ACL, static NAT, CDP and LLDP, OSPFv3, traditional inter-VLAN, VRRP, small school project). Needs filter_netlab 0.4.4.

## 0.4.2 - 2026-12-02 (stable)
- Requires `filter_netlab` 0.4.2, which fixes the loading of the workspace in Moodle.

## 0.4.1 - 2026-12-02 (stable)
- The workspace of a question attempt loads the translated texts of `filter_netlab` 0.4.1 before it is built; requires `filter_netlab` 0.4.1.

## 0.4.0 - 2026-12-02 (stable)
- Added PHP server-side grading verifier (`qtype_netlab\local\verifier`) that re-evaluates static topology/config assertions directly in PHP and recomputes weighted fractions server-side to prevent forged client grades.
- Added Visual Grading Test Builder (`qtype_netlab/test_builder`) above the JSON field supporting all 28 assertion types with two-way sync to raw JSON.
- Added PHPUnit tests verifying server-side grading and anti-tampering protection.
- Expanded CI matrix to 5 Moodle/PHP/DB combinations (Moodle 4.5 to 5.3, MariaDB and PostgreSQL).

## 0.3.0 - 2026-12-02 (stable)
- Added preset templates and starter assertions for all 22 built-in CCNA topologies.

## 0.1.0 - 2026-12-01 (stable)
- Initial release of auto-graded NetLab network simulation question type.
