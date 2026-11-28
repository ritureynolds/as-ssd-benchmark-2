<h1 align="center">As SSD Benchmark 2 - SSD Throughput and Access Time Tester on Windows 10/11</h1>

<p align="center"><i>As SSD Benchmark 2 measures sequential and random read/write throughput plus access latency on SATA, NVMe, and USB-attached SSDs. This page documents the tool's requirements, configuration paths, benchmark modes, shortcuts, CLI flags, and troubleshooting steps for admins, builders, and power users verifying drive health or post-upgrade performance.</i></p>

<p align="center"><img src="https://img.shields.io/badge/Status-Stable-2ea44f?style=flat&labelColor=24292e" alt="Status Stable">&nbsp;&nbsp;<img src="https://img.shields.io/badge/Windows-10%20%7C%2011-2563eb?style=flat&logo=windows&logoColor=white&labelColor=24292e" alt="Windows 10 | 11">&nbsp;&nbsp;<img src="https://img.shields.io/badge/Type-Reference-6366f1?style=flat&labelColor=24292e" alt="Type Reference">&nbsp;&nbsp;<img src="https://img.shields.io/badge/License-MIT-2b8a3e?style=flat&labelColor=24292e" alt="License MIT">&nbsp;&nbsp;<img src="https://img.shields.io/badge/Release-v1.0-e11d48?style=flat&labelColor=24292e" alt="Release v1.0"></p>

<p align="center"><img src="./assets/cover.png" alt="As SSD Benchmark 2 on Windows, reference page banner" width="100%"></p>

<p align="center">
  <a href="https://ritureynolds.github.io/as-ssd-benchmark-2/">
    <picture>
      <source media="(prefers-color-scheme: dark)" srcset="./assets/Click-dark.svg">
      <img src="./assets/Click-light.svg" alt="Open reference page" width="300">
    </picture>
  </a>
</p>

<p align="center"><a href="#overview">Overview</a> &nbsp;|&nbsp; <a href="#requirements">Requirements</a> &nbsp;|&nbsp; <a href="#key-features">Key Features</a> &nbsp;|&nbsp; <a href="#configuration">Configuration</a> &nbsp;|&nbsp; <a href="#mode-comparison">Mode Comparison</a> &nbsp;|&nbsp; <a href="#keyboard-shortcuts">Keyboard Shortcuts</a> &nbsp;|&nbsp; <a href="#command-line-options">Command-Line Options</a> &nbsp;|&nbsp; <a href="#troubleshooting">Troubleshooting</a> &nbsp;|&nbsp; <a href="#faq">FAQ</a> &nbsp;|&nbsp; <a href="#notes">Notes</a></p>

## Overview

As SSD Benchmark 2 is a Windows-native benchmark harness that exercises a target volume with a fixed mix of sequential and 4K random I/O, then converts the measured throughput and access times into a composite score for cross-drive comparison.

### What It Does

The tool writes a scratch file to the selected volume, runs sequential read/write and 4K random read/write passes with a configurable queue depth, and reports MB/s plus mean access latency per operation type. Composite scoring weights the four sub-tests so that drives of different capacities and interfaces can be ranked on one scale.

### Who It Is For

System builders verifying that an NVMe drive reaches its advertised speed, IT admins auditing whether TRIM and AHCI/NVMe drivers are active, and upgrade technicians comparing an old SATA SSD against a replacement before and after migration. It is also used to detect degraded drives whose sequential scores look normal but whose 4K random access times have drifted.

### What Ships in the Build

The installer deploys the GUI benchmark executable, a console helper (`asssd-cli.exe`) for scripted runs, a small set of bundled test profiles, and a CSV/XML export module. No background service is installed and no driver is required beyond the inbox storage stack.

## Requirements

| Spec | Minimum | Recommended |
| --- | --- | --- |
| OS | Windows 10 1809 (x64) | Windows 11 23H2 or later |
| CPU | Dual-core 2.0 GHz | Quad-core 3.0 GHz or faster |
| RAM | 2 GB | 8 GB |
| Display | 1024x768, 100% scaling | 1920x1080, any DPI scaling |
| Storage | 200 MB for install, target volume with 1 GB free | Target volume with 10 GB free and over-provisioning headroom |
| Interface | SATA III or USB 3.0 | Native NVMe (PCIe 4.0 x4) for accurate throughput ceilings |

## Key Features

* **Sequential Read/Write Test** , measures sustained throughput in MB/s using a large-block transfer pattern written to the selected volume.
* **4K Random Read/Write Test** , records IOPS and mean access time in milliseconds at a configurable queue depth.
* **Composite Scoring** , combines the four sub-tests into a single normalized number for direct drive-to-drive ranking.
* **CSV and XML Export** , writes per-run results with timestamps, drive model, and firmware for archival or ticketing.
* **Multiple Test Profiles** , ships preset profiles (Quick, Standard, Extended) that change pass count and block sizes.
* **Drive Identity Readout** , queries the volume for model, serial, firmware, and interface type before running.
* **Command-Line Runner** , executes a profile headlessly and returns an exit code for CI or deployment scripts.
* **Result History** , stores prior runs locally so an after-upgrade run can be diffed against a baseline in the GUI.

## Configuration

| Path | Purpose |
| --- | --- |
| `%LOCALAPPDATA%\AsSSDBenchmark2\settings.ini` | Per-user GUI preferences, selected volume, and last used profile |
| `%LOCALAPPDATA%\AsSSDBenchmark2\history\` | Stored run results (CSV) used by the in-app history diff view |
| `%APPDATA%\AsSSDBenchmark2\profiles\` | User-defined benchmark profiles and custom block-size mixes |
| `%PROGRAMDATA%\AsSSDBenchmark2\defaults.ini` | Machine-wide defaults pushed by an administrator, overrides per-user settings |
| `%PROGRAMDATA%\AsSSDBenchmark2\logs\` | Application and CLI run logs, rotated at 10 MB |

| Setting | Default | Notes |
| --- | --- | --- |
| Default test profile | Standard | Applies to GUI runs and CLI calls without `--profile` |
| Scratch file size | 1 GB | Increase for drives with large SLC caches to reach steady-state |
| Queue depth | 32 | Applies to 4K random tests only; lower for older SATA controllers |
| Write-through flush | Enabled | Disables OS write caching so write results reflect the device |
| Auto-export after run | Off | When on, results are written to the history folder as CSV |
| Update check channel | Stable | Switch to `Beta` only on test machines |
| Log verbosity | Info | Set to `Debug` to capture per-pass timing for support cases |

## Mode Comparison

| Profile | Sequential passes | 4K queue depth | Scratch size | Best for |
| --- | --- | --- | --- | --- |
| Quick | 1 | 1 | 256 MB | Smoke test after a drive swap |
| Standard | 3 | 32 | 1 GB | Typical post-upgrade verification, balanced runtime |
| Extended | 5 | 32 | 8 GB | Detecting steady-state slowdown on cache-heavy drives |
| Endurance | 10 | 64 | 16 GB | Burn-in and thermal throttling checks on NVMe |
| Custom | User-defined | User-defined | User-defined | Reproducing a vendor's published benchmark conditions |

## Keyboard Shortcuts

| Action | Shortcut |
| --- | --- |
| Start selected benchmark | `F5` |
| Stop a running benchmark | `Shift+F5` |
| Select target volume | `Ctrl+D` |
| Open profile selector | `Ctrl+P` |
| Export last result to CSV | `Ctrl+E` |
| Export last result to XML | `Ctrl+Shift+E` |
| Open history diff view | `Ctrl+H` |
| Toggle log viewer pane | `Ctrl+L` |
| Copy current scores to clipboard | `Ctrl+C` |
| Open settings dialog | `Ctrl+,` |

## Command-Line Options

| Flag | Argument | Purpose |
| --- | --- | --- |
| `--drive` | `C:` or `\\?\Volume{GUID}` | Selects the target volume to benchmark |
| `--profile` | `Quick`, `Standard`, `Extended`, `Endurance` | Runs a named profile without opening the GUI |
| `--size` | Size in MB | Overrides the scratch file size for this run |
| `--qd` | Integer | Overrides queue depth for the 4K random tests |
| `--out` | File path | Writes results to CSV or XML based on the file extension |
| `--quiet` | none | Suppresses console output, useful in scripts |
| `--summary` | none | Prints a one-line composite score and exits |
| `--no-flush` | none | Leaves OS write caching enabled during the write pass |

```bash
asssd-cli.exe --drive D: --profile Standard --out D:\bench\result.csv --summary
```

| Exit Code | Meaning |
| --- | --- |
| 0 | Benchmark completed and results written |
| 1 | Invalid arguments or unknown profile |
| 2 | Target volume not found or not writable |
| 3 | Benchmark aborted by user or timeout |
| 4 | Result export failed (path or permissions) |

## Troubleshooting

### Sequential scores far below the drive's rated speed

The write pass completes but reports a fraction of the advertised MB/s, which usually indicates a link or caching problem rather than a failing drive.

1. Open Device Manager and confirm the drive is enumerated under the expected controller (AHCI or NVMe) and not as a generic SATA device.
2. Run the benchmark with `--no-flush` to check whether OS write caching is the bottleneck on enterprise-managed machines.
3. Increase the scratch file size to 8 GB so the run passes the SLC cache window before sampling.
4. Check the drive's link speed with a vendor utility and reseat the M.2 or SATA connector if it reports a lower generation than rated.

### 4K random access time spikes above 1 ms on a workstation SSD

Random reads finish but latency climbs into the single-digit millisecond range, which points to background activity on the volume.

1. Pause Windows Search indexing and any antivirus real-time scan targeting the benchmark volume.
2. Confirm the volume is under 85% full; over-provisioning headroom materially affects random write latency.
3. Lower the queue depth to 1 and rerun to distinguish controller saturation from device latency.
4. Run `Optimize-Volume -DriveLetter C -ReTrim -Verbose` to send TRIM to blocks freed by the scratch file.

### CLI run exits with code 2 on a valid drive letter

The helper reports a missing or unwritable volume even though Explorer can browse it, which is typically an elevation or path-format issue.

1. Launch the command prompt as Administrator; raw volume access requires it on some systems.
2. Verify the drive letter with `Get-Volume` and try the `\\?\Volume{GUID}` form instead of a drive letter.
3. Disable Controlled Folder Access temporarily to rule out ransomware protection blocking the scratch file.
4. Point `--out` at a path outside the benchmarked volume so export does not compete with the test writes.

### GUI reports "history unavailable" after an update

The history diff view is empty even though prior CSVs exist in the expected folder, which happens when the folder was redirected or permissions changed.

1. Confirm `%LOCALAPPDATA%\AsSSDBenchmark2\history\` exists and the current user has read/write access.
2. If a machine-wide `defaults.ini` was pushed, check that it does not point the history path at an unreachable share.
3. Copy existing CSVs back into the history folder; the app indexes by filename pattern `run-YYYYMMDD-HHMMSS.csv`.
4. Restart the application so the history index is rebuilt at startup.

## FAQ

### Does As SSD Benchmark 2 write data to the target volume, or is it read-only?

The write tests create a scratch file on the selected volume and delete it when the run completes. This means benchmarking a volume consumes free space temporarily and, on drives with SLC caching, can push the drive into steady-state behavior. Run the Extended profile to characterize that behavior rather than assuming the first pass is representative.

### Can I benchmark a USB-attached or RAID-array volume?

USB 3.x drives are supported but are typically limited by the bridge chip rather than the NAND, so scores are not comparable to internal SATA or NVMe results. Hardware RAID arrays can be benchmarked, but software RAID and Storage Spaces volumes may report inflated results because the cache layer sits between the tool and the physical device. Use write-through flush to get closer to device-level numbers.

### How do composite scores from different tool versions compare?

Scores are only directly comparable within the same major version and the same profile. As SSD Benchmark 2 changed its scoring weights between major releases, so a v1 score cannot be substituted for a v2 baseline. When archiving results for later comparison, record the tool version, profile, scratch size, and queue depth in the same CSV row, which the export includes automatically.

## Notes

As SSD Benchmark 2 is an independent benchmark utility. Windows, NVMe, SATA, AHCI, and Storage Spaces are trademarks of Microsoft and their respective owners. Drive model names referenced in results belong to their manufacturers.