# Legal v1 — artefak

- `desktop.html` — ekspor Stitch apa adanya (blok A, `/privacy`).
- `measure.mjs` / `report.json` — pengukuran 1440/1024/768/390/360.
- `axe.mjs` / `axe-report.json` — axe-core + Tab walk.
- `render-*.png` — tangkapan layar penuh per lebar.
- `score-a.md` — skor 7 dimensi (4,70).

Jalankan ulang:

```bash
cd design/stitch/legal/v1
node measure.mjs > report.json
node axe.mjs > axe-report.json
```
