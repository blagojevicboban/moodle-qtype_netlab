# NetLab Network Simulation Question Type (`qtype_netlab`)

**Website:** [NetLab on CodeLab Edu](https://codelabedu.com/netlab-moodle) · [playground](https://codelabedu.com/play-netlab) · [free question packs](https://codelabedu.com/packs)

[![Moodle Plugin CI](https://github.com/blagojevicboban/moodle-qtype_netlab/actions/workflows/ci.yml/badge.svg)](https://github.com/blagojevicboban/moodle-qtype_netlab/actions/workflows/ci.yml)
![Moodle 4.5 - 5.3](https://img.shields.io/badge/Moodle-4.5%20--%205.3-orange)
![PHP 8.2+](https://img.shields.io/badge/PHP-8.2%2B-777bb4)
![License GPL v3](https://img.shields.io/badge/License-GPL%20v3-blue)

Auto-graded Moodle Quiz question type for computer networking labs (CCNA 1/2). Students build, configure, or troubleshoot a live network via GUI and Cisco-like IOS CLI and receive partial or full credit automatically with server-side grade verification.

**Live demo:** https://demo.codelabedu.com

![NetLab for Moodle interactive demo](docs/screenshots/hero.gif)

## Features

| Feature | Description |
|---|---|
| 69 Built-in Lab Presets | One-click starter topologies and grading assertions (Troubleshooting, VLSM, VLAN/Trunk, RoaS, L3 SVI, STP, OSPF, NAT/PAT, ACL, DHCP/DNS/HTTP, IPv6, Wi-Fi, HSRP, EtherChannel, Port Security/SSH, RIPv2, eBGP, GRE, Sniffer/Ops, EIGRP, standard ACL, static NAT, CDP/LLDP, OSPFv3, VRRP, school project, subnetting, cabling, services, virtualization, security) |
| 50 Grading Assertion Types | Ping, Ping6, Traceroute, HTTP, DNS, DHCP, Interface, VLAN, VLSM, OSPF, STP Root, NAT Active/Config, HSRP, Wi-Fi, SSH, BGP, TFTP, Sniffer, `config_line`, ACL, Static Route, EtherChannel, Port Security, RIP Config, GRE Tunnel, Device Count, Link Count, Cabling, VLSM Plan, Services, Virtual Machines, Security |
| Server-side Verification | PHP verifier (`qtype_netlab\local\verifier`) re-evaluates static topology/config assertions on the server and recomputes weighted fractions to block forged client grades |
| Exam mode (optional) | With a [CodeLab Runner](https://github.com/blagojevicboban/codelab-runner) 0.45.0 or newer in the settings, or with the connection key of CodeLab (`tiny_codelab`) when **Use the connection key of CodeLab** is on, dynamic checks (ping, routing, DHCP and others) are simulated again on the server. If the runner does not answer, the results of the browser are used |
| Visual Test Builder | Interactive row-based assertion editor above the JSON field with two-way sync and toggleable raw JSON view |
| Question Bank | 34 questions in Serbian for Computer networks III in `examples/rm-3/` (Moodle XML) |
| Backup & Restore | Full Moodle quiz/course backup and restore support |

## Screenshots

| Interactive Lab Workspace | Cisco-like IOS CLI |
|---|---|
| ![NetLab quiz workspace](docs/screenshots/01-workspace-ospf.png) | ![Cisco-like IOS CLI](docs/screenshots/04-cli.png) |

![L1–L7 Simulation Mode & Packet Verification](docs/screenshots/05-simulation-mode.png)

## Requirements & Installation

- Moodle 4.5 to 5.3, PHP 8.2+
- Required dependency: [filter_netlab](https://github.com/blagojevicboban/moodle-filter_netlab)
- Install into `question/type/netlab`.

## The NetLab Plugin Family

- [filter_netlab](https://github.com/blagojevicboban/moodle-filter_netlab) — Core network simulator engine, workspace UI, IOS CLI, presets, and grader.
- [tiny_netlab](https://github.com/blagojevicboban/moodle-tiny_netlab) — TinyMCE plugin for inserting and editing interactive NetLab topologies.
- **qtype_netlab** (this plugin) — Auto-graded network simulation question type.

## Support the project

This plugin is free and open source, and every feature in it stays free. If it is useful in your teaching, you can support its development:

- [Sponsor on GitHub](https://github.com/sponsors/blagojevicboban)
- [Donate via PayPal](https://paypal.me/blagojevicboban)

A donation is voluntary. It does not unlock features or buy support. Bug reports and ideas are just as welcome in the issue tracker of this repository.

## License

GNU GPL v3 or later. Copyright 2026 Boban Blagojević.
