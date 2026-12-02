# NetLab Network Simulation (Moodle Question Type)

[![Moodle Plugin CI](https://github.com/blagojevicboban/moodle-qtype_netlab/actions/workflows/ci.yml/badge.svg)](https://github.com/blagojevicboban/moodle-qtype_netlab/actions/workflows/ci.yml)
[![Moodle](https://img.shields.io/badge/Moodle-4.5%20to%205.3-orange.svg)](https://moodle.org)
[![PHP](https://img.shields.io/badge/PHP-8.2%2B-purple.svg)](https://php.net)
[![License](https://img.shields.io/badge/License-GPL%20v3-blue.svg)](LICENSE)

**NetLab Network Simulation** (`qtype_netlab`) lets teachers create **auto-graded interactive computer networking tasks** in Moodle Quizzes with weighted partial credit.

- Live demo: [https://demo.codelabedu.com/](https://demo.codelabedu.com/) · Portal: [https://codelabedu.com/](https://codelabedu.com/)
- Documentation: [Teacher Guide (EN)](docs/TEACHER_GUIDE.md) · [Priručnik za nastavnike (SR)](docs/PRIRUCNIK_ZA_NASTAVNIKE.md)

## Features
- **14 Built-in Lab Presets** with automatic starter grading assertions in the question authoring form.
- **Weighted Assertions & Partial Credit:** `ping`, `ping6`, `traceroute`, `http`, `dns`, `dhcp`, `interface`, `vlan`, `ospf_neighbor`, `stp_root`, `nat_active`, and non-overlapping **`vlsm`** subnetting checks.
- **Full Attempt Review:** Teachers inspect each student's submitted topology and per-assertion pass/fail report.
- **Moodle Backup & Restore** and GDPR Null Privacy Provider included.

## Requirements & Companion Plugins
- Requires [`moodle-filter_netlab`](https://github.com/blagojevicboban/moodle-filter_netlab).
- Pairs with [`moodle-tiny_netlab`](https://github.com/blagojevicboban/moodle-tiny_netlab) for interactive lesson pages.

## License
GNU GPL v3 or later.
