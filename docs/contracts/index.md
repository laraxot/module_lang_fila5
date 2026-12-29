---
title: "Lang behavioral contract index"
type: note
created: 2026-11-30
updated: 2026-12-28
---

# Lang behavioral contract index

This is the machine-readable inventory of behavioral contracts owned by the **Lang** module.

A contract describes an existing public operation or boundary. It names the owner, input, output, stable invariants, side effects and their order, errors, and non-goals. Every invariant gets a stable ID and a Pest group when a test exists; missing coverage is recorded as debt instead of being implied away.

## Contracts

- [auto-label-action](operazioni-generali.md#auto-label-action-09ce570b50)
- [clean-placeholder-translations-action](operazioni-generali.md#clean-placeholder-translations-action-f5874e8615)
- [get-all-module-translation-action](operazioni-generali.md#get-all-module-translation-action-f36c63b9cd)
- [get-all-translation-action](operazioni-generali.md#get-all-translation-action-abdb2030e7)
- [get-trans-path-action](operazioni-generali.md#get-trans-path-action-426e79a8cc)
- [language-switcher-component](operazioni-generali.md#language-switcher-component-be06a715a4)
- [language-switcher-view-data](operazioni-generali.md#language-switcher-view-data-83346e14cb)
- [language-switcher](language-switcher.md)
- [list-locale-options-action](operazioni-generali.md#list-locale-options-action-97fa62c60e)
- [merge-translations-action](operazioni-generali.md#merge-translations-action-b026096332)
- [publish-translation-action](operazioni-generali.md#publish-translation-action-29d3ddaac4)
- [read-translation-file-action](operazioni-generali.md#read-translation-file-action-5ba88e267c)
- [record-missing-translation-action](operazioni-generali.md#record-missing-translation-action-1074317653)
- [get-default-translatable-locale-action](operazioni-generali.md#get-default-translatable-locale-action-f304cb7f27)
- [get-translatable-locales-action](operazioni-generali.md#get-translatable-locales-action-66114d0e5c)
- [save-trans-action](operazioni-generali.md#save-trans-action-26cf0fc7e4)
- [sync-translations-action](operazioni-generali.md#sync-translations-action-070aeabbf6)
- [trans-array-action](operazioni-generali.md#trans-array-action-b7b4f1b5e2)
- [trans-collection-action](operazioni-generali.md#trans-collection-action-83c42de12f)
- [write-translation-file-action](operazioni-generali.md#write-translation-file-action-e9cac47d24)

## Authoring

Use [Xot contract authoring standard](../../../Xot/docs/contracts/contract-authoring-standard.md) and the shared template. Legacy behavior is documented as-is and is not a model for new code.
