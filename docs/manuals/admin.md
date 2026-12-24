# Lang — manuale admin

Scopo: testi dell'interfaccia completi e coerenti in ogni lingua,
senza toccare il codice dei moduli proprietari dei testi.

Accesso: pannello Filament della base, sezione Lang.

Operazioni (risorse reali):
1. File di traduzione (TranslationFileResource): elenco file per
   modulo e lingua; apri il file da correggere.
2. Editor traduzioni: modifica i valori, non le chiavi; salva e
   ricontrolla la schermata interessata nell'applicazione.
3. Sincronizzazione chiavi: allinea le chiavi tra lingue quando un
   modulo aggiunge testi; poi traduci i valori nuovi.
4. Dashboard e SettingPage: stato e impostazioni esposte.

Cosa non puoi fare: tradurre automaticamente (nessuna traduzione
automatica verificata nel modulo), cambiare testi che stanno nel
codice senza passare dal file di lingua del modulo proprietario.

Errori frequenti: chiave rinominata in una lingua sola; segnaposto
(:nome, :count) cancellati nella traduzione.

Screenshot da catturare: elenco TranslationFileResource (admin),
editor con chiave mancante evidenziata, SettingPage. Nessuno
screenshot Lang reale in repo.
