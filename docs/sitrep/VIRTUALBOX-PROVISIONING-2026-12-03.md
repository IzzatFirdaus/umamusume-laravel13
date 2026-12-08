# VirtualBox provisioning and containment receipt, 3 December 2026

Coordinator disposition: **installation approval required; containment unaccepted; v3.0.0 NOT QUALIFIED**. This receipt supersedes the QEMU provisioning request. The QEMU security guidance excludes reliance on TCG for guest isolation. No hypervisor or guest image was installed. [QEMU security model](https://www.qemu.org/docs/master/system/security.html)

## Observed host

| Requirement | Direct observation | Disposition |
| --- | --- | --- |
| Platform | Windows 11 Home Single Language 26H2, x64, build 26300.10075. Intel Core i5-8300H, 4 cores, 8 logical processors. | Oracle lists released Windows 11 x64 hosts. Vendor certification of this exact build was not established. |
| Hardware assistance | Windows reports a hypervisor present, VBS running (status 2) and security service 2 running. WMI reports firmware virtualization, VM monitor extensions and SLAT as false in this context. Win32 processor-feature queries for firmware virtualization and SLAT returned zero. | Direct VT-x availability to VirtualBox is unproven. Oracle documents automatic use of the Microsoft hypervisor on an active Hyper-V host and possible performance degradation. Require a guest boot and engine log under the existing host settings. |
| Optional platforms | Windows Hypervisor Platform and Virtual Machine Platform reported InstallState 2 (disabled). | No Windows feature was enabled. If the installed core cannot run the guest through the existing hypervisor, stop before changing Windows features, BIOS, VBS or Memory Integrity. |
| Capacity | 15.9 GiB physical RAM, 4.8 GiB available at sampling. Roughly 70 GiB free on C: and 31 GiB on D:. | A modest headless guest with 2 vCPUs and a dynamically allocated disk is a provisioning candidate. Reserve capacity before allocating guest RAM or expanding dependencies. The snapshot does not demonstrate sufficient headroom for the full browser or clean-install gates. |
| Installation | No VBoxManage on PATH or at the default install path, no matching running VirtualBox process or VBox kernel driver observed. Prior uninstall registration check found no VirtualBox package. Windows Installer executable present, service stopped. x64 VC runtime v14.51.36247.00 registered. Coordinator process is non-elevated. | Machine installation of the base application and support driver needs an administrator. Use the protected default Program Files location. |

Official references: [Oracle installation and feature selection](https://docs.oracle.com/en/virtualization/virtualbox/7.2/user/installation.html), [supported hosts](https://docs.oracle.com/en/virtualization/virtualbox/7.2/user/hostossupport.html), [Hyper-V coexistence](https://docs.oracle.com/en/virtualization/virtualbox/7.2/user/AdvancedTopics.html), [security](https://docs.oracle.com/en/virtualization/virtualbox/7.2/user/Security.html), [network modes](https://docs.oracle.com/en/virtualization/virtualbox/7.2/user/networkingdetails.html).

## One installation decision

Approve a one-time administrator installation of the free Oracle VirtualBox 7.2.22 Windows x64 **base application** using the installer's `VBoxApplication` feature, including the core `VBoxSup.sys` host support driver. Oracle lists `VirtualBox-7.2.22-175245-Win.exe` with SHA-256 `afd0ff1656cbe04ed88ce619594ae021419d97cce89fa9bdc443e9a963f1713f`. This is the publisher's checksum; no installer was downloaded. Verify both the downloaded file and its Oracle Authenticode signature before elevation. Omit USB, bridged/host-only network drivers, Python bindings, Extension Pack and Guest Additions. Use no paid components. The approval covers the core installer and driver only. A reboot, security change or additional Windows feature must not be silently bundled into that action. [Oracle checksum list](https://download.virtualbox.org/virtualbox/7.2.22/SHA256SUMS)

## Candidate and transfer manifest

Reapplication of the reviewed patch to frozen commit `a25210f5772298a80d67d25f09d38165d6e81faa` in a private temporary Git index reproduced complete tree `215e283401c55f1d8054f6c576e5b9b782a3324f`. No worktree was created. The frozen checkout remained clean. All 21 registered worktrees were retained.

The local package at `.scratch-uma/recovery-20261203/virtualbox-source-v1/` has two independently identifiable inventories:

- `transfer-manifest.csv` records all 2,768 tracked paths with Git mode and object ID from tree metadata, staging decision, reason, staged SHA-256 where applicable and synthetic replacement disposition. SHA-256 of the manifest is `bc25f219656526f20d36c1698669a72c816fb53473581bcaeec8a1ea64e17870`.
- `contents.sha256.tsv` records the relative paths and content hashes of the 15 staged files under `input/`. SHA-256 of this sorted inventory is `d74ab7f1bbe5c11cf6e46a6e2b3ddcd8504e5a2acd9e8604f23e16767efb1688`. The directory contains no reparse point. These inputs are framework entrypoints, dependency metadata, acquisition validation and containment source. No dependencies, runtime, build artifacts or synthetic replacements have been installed or generated.

The remaining **2,753 paths are excluded**. The package is a partial, local provisioning input and cannot run the application. Nothing was transferred externally or to a guest. The corrected acquisition spec builds fresh rows but also consumes the Rice Shower report identifier, imported evidence and catalog data. Its input dependencies need B3 classification before admission to a runnable bundle. Do not copy the working tree, private Git repository, host environment, historic run records or built dependency trees as a shortcut.

**Advisor database provenance.** Git history first shows the tracked path `app/private/advisor-index/advisor.sqlite` in recovery preservation commit `6cc3ede1` dated 2026-11-25. Tree metadata reports a 49,152-byte blob. The provider resolves the configured index path through Laravel's `storage_path()`; the same relative string does not identify the root-level tracked copy as the runtime index. No generating source, synthetic-only origin or approval for its contents was established. The tracked database was excluded by path before reading allowed blobs. It was never opened, queried, content-hashed or transferred. No replacement was made.

## Enforcement and O3

The coordinating session retains host terminal, filesystem and connector access and is **ineligible as the execution agent**. Even after installation, admit only a separately configured guest-local runner with a reviewed capability list: no host terminal, browser controller, MCP, connector credentials, alternate executor or guest-to-host control bridge. Use reviewed read-only input media, guest-local dependencies, synthetic fixtures and guest-local output. Disable all network adapters, folder shares, clipboard, drag-and-drop, USB, raw disks and port forwarding. A host reviewer can observe the proof without granting the runner access back to the host.

| Acceptance criterion | Observed result |
| --- | --- |
| Hardware-assisted guest boot on this host, restricted execution-agent identity and independent enforcement review | Not run. Core application and driver absent. No independent acceptance. |
| Guest SQLite write/read, child-process restrictions, synthetic host sentinel read/write denial, path alias and junction controls, operational-service isolation and guest-only dependencies/artifacts | Not run. No current guest boundary. |
| Existing B1 §4.2 rows 1–3 (marked agent, misleading role and markerless isolated-role refusals), 4–5 (positive A and mismatched B including cached/reconnected paths), 6–8 (ordinary simulated read and negative/positive operator decisions) | **0/8 run**. Preserve method, launcher/entrypoint, marker, signal and interactive dimensions from the existing matrix. No canonical database probes. |
| Corrected acquisition tests | **0/4 run**, no exit codes. Source-reviewed cases cover refusal at 90 with the specific 91-SP budget error and no requested pivot, acceptance at exactly 91 following correction, corrected planner affordability, and zero-SP refusal with both turn records preserved. |

Conditional O3 remains authorised once its prerequisites have independent acceptance. The earlier recovery receipt contains the exact focused command and payload. No prior test result transfers to this package.

## Ownership and release composition

The coordinator retrieved local MCP messages #1029, #1030, #1031 and #1032. They are coordinator-originated notices to Infrastructure, Fullstack and Docs, followed by a multi-recipient delivery. The subsequent read found no specialist acknowledgement. Notice #1033 supersedes the environment selection on those same responsibilities. Actual recipient acknowledgement remains outstanding.

Fullstack retains composition ownership. Preserve the corrected Rice Shower implementation and all four approved themes, including Dreamer's Dawn **in addition to** EVA-01, all ten accents, and the first-paint, revision, save, suppression and accessibility contracts. Exclude the PR 29 embedding-provider change. Production artwork and Preferences bento remain owner-gated. No application source, remote draft, master ref or tag was changed.

MCP #1034 delivered this receipt and the corrected Docs addendum to the existing owners.
