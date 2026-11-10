<?php
/**
 * ies-globe-widget.php
 * Reusable "IES Global Deployments" 3D globe (globe.gl / Three.js).
 *
 * 
 * 
 *
 * Categories: awos | aviation | forecast | env | ews
 */

// ── CATEGORIES ───────────────────────────────────────────────
$ies_cats = [
    'awos'     => ['label' => 'AWOS & Observation Systems', 'color' => '#00ff66'],
    'aviation' => ['label' => 'Aviation Weather Systems',   'color' => '#0099ff'],
    'forecast' => ['label' => 'Forecasting & Hydromet',     'color' => '#ff9900'],
    'env'      => ['label' => 'Environmental Monitoring',   'color' => '#cc66ff'],
    'ews'      => ['label' => 'Early Warning Systems',      'color' => '#ff4d4d'],
];

// ── HELPER: a project entry (year = 2025, 'ongoing' or null) ─
if (!function_exists('ies_p')) {
    function ies_p($name, $cat, $year = null, $note = null) {
        return ['name' => $name, 'cat' => $cat, 'year' => $year, 'note' => $note];
    }
}
$ultima = ies_p('ULTIMA Aviation Weather System', 'aviation');

// ── DEPLOYMENTS ──────────────────────────────────────────────
$ies_locations = [
    ['country' => 'India', 'lat' => 20.59, 'lng' => 78.96, 'projects' => [
        ies_p('H-AWOS: 10 heliport sites', 'awos', 2023),
        ies_p('INSAT satellite data processing (IMD)', 'forecast'),
        ies_p('Flood forecasting, 55 AWS (CWC)', 'forecast'),
        ies_p('Microwave radiometer network (Indian Air Force)', 'env'),
        $ultima,
    ]],
    ['country' => 'Canada', 'lat' => 56.13, 'lng' => -106.35, 'projects' => [
        ies_p('Polar Epsilon, MODIS reception (DND)', 'env'),
        ies_p('METSIS / SATNET & NCCS', 'forecast'),
        $ultima,
    ]],
    ['country' => 'Tonga', 'lat' => -21.18, 'lng' => -175.2, 'projects' => [
        ies_p('Integrated Forecasting Platform & EWS (World Bank)', 'ews', 2025, 'with HYDS'),
    ]],
    ['country' => 'Burkina Faso', 'lat' => 12.24, 'lng' => -1.56, 'projects' => [
        ies_p('Met-WebGIS forecasting system, ANAM (WMO)', 'forecast', 2025),
    ]],
    ['country' => 'Saudi Arabia', 'lat' => 23.89, 'lng' => 45.08, 'projects' => [
        ies_p('Sand & Dust Storm Warning System (NCM)', 'ews', 'ongoing', '600 AWS, 4 LIDAR'),
        ies_p('AMDAR atmospheric profiling (NCM)', 'forecast', 'ongoing'),
    ]],
    ['country' => 'Kenya', 'lat' => -0.02, 'lng' => 37.91, 'projects' => [
        ies_p('WAFS-WebGIS briefing system, 10 airports', 'aviation', 2025),
        $ultima,
    ]],
    ['country' => 'Cuba',    'lat' => 21.52, 'lng' => -77.78, 'projects' => [ies_p('WAFS-WebGIS', 'aviation'), $ultima]],
    ['country' => 'Somalia', 'lat' => 5.15,  'lng' => 46.2,   'projects' => [ies_p('WAFS-WebGIS', 'aviation'), $ultima]],
    ['country' => 'Morocco', 'lat' => 31.79, 'lng' => -7.09,  'projects' => [ies_p('Tiger Project, water resources', 'env'), $ultima]],
    ['country' => 'Algeria', 'lat' => 28.03, 'lng' => 1.66,   'projects' => [$ultima]],
    ['country' => 'Bahrain', 'lat' => 26.07, 'lng' => 50.56,  'projects' => [ies_p('Weather forecasting facility & TV rendering', 'forecast'), $ultima]],
    ['country' => 'Brazil',        'lat' => -14.24, 'lng' => -51.93, 'projects' => [$ultima]],
    ['country' => 'Venezuela',     'lat' => 6.42,   'lng' => -66.59, 'projects' => [$ultima]],
    ['country' => 'USA',           'lat' => 39.83,  'lng' => -98.58, 'projects' => [$ultima]],
    ['country' => 'Hong Kong',     'lat' => 22.32,  'lng' => 114.17, 'projects' => [$ultima]],
    ['country' => 'Brunei',        'lat' => 4.54,   'lng' => 114.73, 'projects' => [$ultima]],
    ['country' => 'South Korea',   'lat' => 35.91,  'lng' => 127.77, 'projects' => [$ultima]],
    ['country' => 'Malta',         'lat' => 35.94,  'lng' => 14.38,  'projects' => [$ultima]],
    ['country' => 'New Caledonia', 'lat' => -20.9,  'lng' => 165.62, 'projects' => [$ultima]],
];

// Safe JSON for embedding inside <script>
$ies_json_flags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
?>

<div id="ies-globe" class="ies-globe">
  <div id="ies-globe-canvas" aria-hidden="true"></div>

  <div class="ies-panel">
    <h3>IES Projects</h3>
    <div id="ies-legend"></div>
    <p class="ies-hint">Click legend items to filter topic. Click marker for project title. Pulsing markers = projects delivered 2023 or later. IES Ultima = legacy aviation system.</p>
  </div>
</div>

<!-- Text version for screen readers and search engines -->
<details class="ies-list">
  <summary>View deployments as a list</summary>
  <ul>
    <?php foreach ($ies_locations as $loc): ?>
      <li><strong><?= htmlspecialchars($loc['country']) ?></strong>:
        <?= htmlspecialchars(implode('; ', array_column($loc['projects'], 'name'))) ?></li>
    <?php endforeach; ?>
  </ul>
</details>

<style>
/*.ies-globe{position:relative;width:100%;height:min(850px,80vh);min-height:420px;background:#244a65;border-radius:12px;overflow:hidden}*/
.ies-globe{position:relative;width:100%;height:min(850px,80vh);min-height:420px;background:#000011;border-radius:12px;overflow:hidden}
#ies-globe-canvas{width:100%;height:100%}
.ies-panel{position:absolute;top:16px;left:16px;z-index:10;max-width:270px;background:rgba(0,0,0,.6);-webkit-backdrop-filter:blur(4px);backdrop-filter:blur(4px);color:#fff;padding:14px 16px;border-radius:10px;font-size:14px}
/*.ies-panel h3{margin:0 0 10px;font-size:1rem;color:#fff}*/
.ies-panel h3{margin:0 0 12px;font-size:1.15rem;font-weight:600;color:#fff;font-family:inherit}    
.ies-legend-btn{display:flex;align-items:center;gap:8px;width:100%;background:none;border:0;color:#fff;padding:5px 0;text-align:left;cursor:pointer;font:inherit}
.ies-legend-btn.off{opacity:.4;text-decoration:line-through}
.ies-dot{display:inline-block;width:12px;height:12px;border-radius:50%;flex-shrink:0}
.ies-hint{margin:10px 0 0;font-size:12px;opacity:.75;line-height:1.4}
.ies-tip{padding:10px 12px;min-width:230px;max-width:300px;background:rgba(10,25,40,.92);color:#fff;border-radius:8px;font-size:13px}
.ies-tip h4{margin:0 0 6px;font-size:1rem;color:#fff}
.ies-tip ul{margin:0;padding:0;list-style:none}
.ies-tip li{display:flex;gap:8px;align-items:flex-start;margin:4px 0}
.ies-tip .ies-dot{margin-top:4px;width:9px;height:9px}
.ies-tip small{opacity:.65}
/*ies-list{margin-top:12px}*//
/*.ies-list ul{columns:2;column-gap:32px}*//
.ies-list{margin-top:16px;font-family:inherit}
.ies-list summary{cursor:pointer;font-size:.72rem;font-weight:700;letter-spacing:3px;text-transform:uppercase;color:#087990;padding:10px 0}
.ies-list ul{list-style:none;padding:0;margin:8px 0 0;columns:2;column-gap:32px}
.ies-list li{padding:9px 0 9px 30px;position:relative;font-size:.93rem;line-height:1.5;border-bottom:1px solid #edf3f8;color:#333;break-inside:avoid}
.ies-list li::before{content:'\F26E';font-family:'Bootstrap Icons';position:absolute;left:0;top:9px;color:#087990;font-size:1rem}
.ies-list li strong{color:#052c65;font-weight:600}   
@media (max-width:600px){.ies-panel{max-width:200px;font-size:12px}.ies-hint{display:none}.ies-list ul{columns:1}}
</style>

<script src="https://unpkg.com/globe.gl@2"></script>
<script>
(function () {
  // Data comes from the PHP arrays at the top of this file
  const CATS = <?= json_encode($ies_cats, $ies_json_flags) ?>;
  const locations = <?= json_encode($ies_locations, $ies_json_flags) ?>;

  const esc = s => String(s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  const active = new Set(Object.keys(CATS));
  const isRecent = pr => pr.year === 'ongoing' || (typeof pr.year === 'number' && pr.year >= 2023);

  function visible() {
    return locations.map(l => {
      const projects = l.projects.filter(pr => active.has(pr.cat));
      if (!projects.length) return null;
      const counts = {};
      projects.forEach(pr => counts[pr.cat] = (counts[pr.cat] || 0) + 1);
      const main = Object.keys(counts).sort((a, b) => counts[b] - counts[a])[0];
      return Object.assign({}, l, {
        projects: projects,
        color: CATS[main].color,
        size: Math.min(0.9, 0.35 + projects.length * 0.12),
        recent: projects.some(isRecent)
      });
    }).filter(Boolean);
  }

  const el  = document.getElementById('ies-globe-canvas');
  const box = document.getElementById('ies-globe');

  const globe = Globe()(el)
    .globeImageUrl('https://unpkg.com/three-globe@2/example/img/earth-blue-marble.jpg')
    .bumpImageUrl('https://unpkg.com/three-globe@2/example/img/earth-topology.png')
    /*.backgroundColor('#244a65')*/
    .backgroundColor('#000011')
    .backgroundImageUrl('https://unpkg.com/three-globe@2/example/img/night-sky.png')
    .showAtmosphere(true).atmosphereColor('#69b6ff').atmosphereAltitude(0.18)
    .pointLat('lat').pointLng('lng').pointAltitude(0.06)
    .pointRadius('size').pointColor('color')
    .pointLabel(d => `
      <div class="ies-tip">
        <h4>${esc(d.country)}</h4>
        <ul>${d.projects.map(pr => `
          <li><span class="ies-dot" style="background:${CATS[pr.cat].color}"></span>
          <span>${esc(pr.name)}${pr.year ? ` <small>(${esc(pr.year)})</small>` : ''}${pr.note ? ` <small>· ${esc(pr.note)}</small>` : ''}</span></li>`).join('')}
        </ul>
      </div>`)
    .onPointClick(d => {
      globe.controls().autoRotate = false;
      globe.pointOfView({ lat: d.lat, lng: d.lng, altitude: 1.4 }, 900);
    })
    .ringLat('lat').ringLng('lng')
    .ringColor(() => t => `rgba(255,255,255,${1 - t})`)
    .ringMaxRadius(4).ringPropagationSpeed(1.5).ringRepeatPeriod(1600);

  function refresh() {
    const data = visible();
    globe.pointsData(data);
    globe.ringsData(data.filter(d => d.recent));
  }

  const legend = document.getElementById('ies-legend');
  Object.keys(CATS).forEach(key => {
    const c = CATS[key];
    const b = document.createElement('button');
    b.type = 'button';
    b.className = 'ies-legend-btn';
    b.setAttribute('aria-pressed', 'true');
    b.innerHTML = '<span class="ies-dot" style="background:' + c.color + '"></span>' + esc(c.label);
    b.addEventListener('click', () => {
      const on = !active.has(key);
      if (on) active.add(key); else active.delete(key);
      b.classList.toggle('off', !on);
      b.setAttribute('aria-pressed', String(on));
      refresh();
    });
    legend.appendChild(b);
  });

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const controls = globe.controls();
  controls.autoRotate = !reduceMotion;
  controls.autoRotateSpeed = 0.25;
  globe.pointOfView({ lat: 20, lng: 20, altitude: 2.2 }, 0);

  new ResizeObserver(() => globe.width(box.clientWidth).height(box.clientHeight)).observe(box);

  refresh();
})();
</script>
