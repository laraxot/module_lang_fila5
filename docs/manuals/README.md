# Manuali Lang — indice

Scopo: internazionalizzazione e traduzioni dell'interfaccia, editor
admin, sincronizzazione chiavi, selettore lingua.

Tipi di utente:
- Utente normale (anche ospite): cambia lingua con il selettore.
  Vedi [user.md](user.md).
- Admin: modifica traduzioni e file di lingua. Vedi [admin.md](admin.md).
- Superadmin: nessuna funzione aggiuntiva nel modulo.
  Vedi [superadmin.md](superadmin.md).

Accesso: il modulo non definisce ruoli propri nel codice verificato
(nessuna cartella `app/Policies`, nessun riferimento a superadmin):
chi entra nel pannello `admin` lo decide la base ospitante con il
modulo User. Admin e superadmin qui sono quindi i ruoli della base,
non permessi inventati dal modulo.

Screenshot: solo `docs/manuals/assets/front-office-home.png`,
superficie condivisa, non una schermata Lang. Da catturare: vedi
manuali.
