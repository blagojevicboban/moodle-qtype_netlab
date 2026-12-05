# Changelog — qtype_netlab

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
