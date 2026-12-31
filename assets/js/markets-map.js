(() => {
  'use strict';

  function initRealExportMap() {
    const container = document.getElementById('realExportMap');
    const dataEl = document.getElementById('marketsData');
    if (!container || !dataEl || !window.d3 || !window.topojson) return;

    const markets = JSON.parse(dataEl.textContent);
    const marketByIso = new Map(markets.map((m) => [String(m.iso), m]));
    const TIRUPPUR = [77.3411, 11.1085];
    const INDIA_ISO = '356';
    let activeCode = markets[0]?.code || 'FR';

    const W = 820;
    const H = 480;

    const svg = d3.select(container)
      .append('svg')
      .attr('viewBox', `0 0 ${W} ${H}`)
      .attr('class', 'real-map-svg')
      .attr('preserveAspectRatio', 'xMidYMid meet');

    const defs = svg.append('defs');
    const glow = defs.append('filter').attr('id', 'pinGlow');
    glow.append('feGaussianBlur').attr('stdDeviation', '3').attr('result', 'blur');
    const merge = glow.append('feMerge');
    merge.append('feMergeNode').attr('in', 'blur');
    merge.append('feMergeNode').attr('in', 'SourceGraphic');

    // Crop Natural Earth projection cleanly onto the Europe -> India trade corridor
    const projection = d3.geoMercator()
      .center([38, 37])
      .scale(415)
      .translate([W / 2, H / 2]);

    const path = d3.geoPath().projection(projection);

    // Subtle ocean & graticule
    svg.append('rect').attr('width', W).attr('height', H).attr('rx', 14).attr('fill', '#0A1E30');
    svg.append('path')
      .datum(d3.geoGraticule().step([15, 15])())
      .attr('d', path)
      .attr('fill', 'none')
      .attr('stroke', 'rgba(255,255,255,0.05)')
      .attr('stroke-width', 0.8);

    const countriesLayer = svg.append('g').attr('class', 'map-countries');
    const arcsLayer = svg.append('g').attr('class', 'map-arcs');
    const pinsLayer = svg.append('g').attr('class', 'map-pins');

    const updateCard = (code) => {
      const m = markets.find((x) => x.code === code);
      if (!m) return;
      activeCode = code;

      document.querySelectorAll('[data-market-code]').forEach((el) => {
        el.classList.toggle('is-active', el.dataset.marketCode === code);
      });

      const flagEl = document.getElementById('marketFlag');
      const nameEl = document.getElementById('marketName');
      const regionEl = document.getElementById('marketRegion');
      const noteEl = document.getElementById('marketNote');
      if (flagEl) { flagEl.src = m.flag; flagEl.alt = m.name + ' map flag'; }
      if (nameEl) nameEl.textContent = m.name;
      if (regionEl) regionEl.textContent = m.region;
      if (noteEl) noteEl.textContent = m.note;

      countriesLayer.selectAll('path.country')
        .classed('is-active', (d) => {
          const hit = marketByIso.get(String(d.id).padStart(3, '0'));
          return hit && hit.code === code;
        });

      arcsLayer.selectAll('path.trade-arc')
        .classed('is-active', (d) => d.code === code)
        .each(function (d) { if (d.code === code) this.parentNode.appendChild(this); });

      pinsLayer.selectAll('g.geo-pin')
        .classed('is-active', (d) => d.code === code);
    };

    d3.json('assets/js/vendor/countries-110m.json').then((world) => {
      const countries = topojson.feature(world, world.objects.countries).features;

      countriesLayer.selectAll('path.country')
        .data(countries)
        .join('path')
        .attr('class', (d) => {
          const id = String(d.id).padStart(3, '0');
          if (id === INDIA_ISO) return 'country is-origin';
          const m = marketByIso.get(id);
          if (m) return `country is-market ${m.code === activeCode ? 'is-active' : ''}`;
          return 'country';
        })
        .attr('d', path)
        .on('click', (event, d) => {
          const m = marketByIso.get(String(d.id).padStart(3, '0'));
          if (m) updateCard(m.code);
        })
        .append('title')
        .text((d) => {
          const id = String(d.id).padStart(3, '0');
          if (id === INDIA_ISO) return 'India — Tiruppur Manufacturing Hub';
          const m = marketByIso.get(id);
          return m ? `${m.name} (${m.region})` : (d.properties?.name || '');
        });

      // Great-circle geodesic trade arcs from Tiruppur to each European market
      arcsLayer.selectAll('path.trade-arc')
        .data(markets)
        .join('path')
        .attr('class', (d) => `trade-arc ${d.code === activeCode ? 'is-active' : ''}`)
        .attr('d', (d) => path({ type: 'LineString', coordinates: [TIRUPPUR, [d.lon, d.lat]] }))
        .attr('fill', 'none');

      // Market destination pins
      const pins = pinsLayer.selectAll('g.geo-pin')
        .data(markets)
        .join('g')
        .attr('class', (d) => `geo-pin ${d.code === activeCode ? 'is-active' : ''}`)
        .attr('transform', (d) => {
          const p = projection([d.lon, d.lat]);
          return `translate(${p[0]}, ${p[1]})`;
        })
        .attr('role', 'button')
        .attr('tabindex', 0)
        .attr('aria-label', (d) => `Select ${d.name}`)
        .on('click', (e, d) => updateCard(d.code))
        .on('keydown', (e, d) => {
          if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            updateCard(d.code);
          }
        });

      pins.append('circle').attr('class', 'pin-ring').attr('r', 9);
      pins.append('circle').attr('class', 'pin-core').attr('r', 4.5);

      // Origin hub pin: Tiruppur, India
      const tPos = projection(TIRUPPUR);
      const origin = pinsLayer.append('g')
        .attr('class', 'origin-pin')
        .attr('transform', `translate(${tPos[0]}, ${tPos[1]})`);
      origin.append('circle').attr('r', 12).attr('fill', 'rgba(217,154,36,0.3)');
      origin.append('circle').attr('r', 6).attr('fill', '#B94D2C').attr('stroke', '#F8F4EA').attr('stroke-width', 2).attr('filter', 'url(#pinGlow)');
      origin.append('text')
        .attr('x', -10).attr('y', 22)
        .attr('text-anchor', 'end')
        .attr('fill', '#E9B54E')
        .attr('font-family', 'Plus Jakarta Sans, sans-serif')
        .attr('font-size', '11')
        .attr('font-weight', '800')
        .text('TIRUPPUR, INDIA');

      // Hook right-hand country pill buttons to the real map
      document.querySelectorAll('.market-pill[data-market-code]').forEach((btn) => {
        btn.addEventListener('click', () => updateCard(btn.dataset.marketCode));
      });
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initRealExportMap);
  } else {
    initRealExportMap();
  }
})();
