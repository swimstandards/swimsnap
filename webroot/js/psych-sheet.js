(() => {
  const sheet = document.getElementById('psych-sheet');
  const search = sheet.querySelector('#psych-search');
  const division = sheet.querySelector('#psych-division');
  const eventSelect = sheet.querySelector('#psych-event');
  const results = sheet.querySelector('#psych-events');
  const status = sheet.querySelector('#psych-status');
  const payload = sheet.querySelector('#exportJsonData');

  if (!payload) {
    status.textContent = 'Seeded entries could not be loaded.';
    return;
  }

  const label = (count, singular, plural) => `${count.toLocaleString()} ${count === 1 ? singular : plural}`;
  const normalize = text => text.toLocaleLowerCase();
  const events = JSON.parse(payload.textContent).document.data.events.map((event, index) => {
    const number = event.event_number == null ? '' : `Event ${event.event_number}`;
    const title = [event.gender, event.event_name].filter(Boolean).join(' ');
    return {
      id: String(index),
      division: event.gender || '',
      number,
      title,
      searchText: normalize(`${number} ${title}`),
      seeds: (event.seeds || []).map(seed => ({
        ...seed,
        searchText: normalize([seed.name, seed.team, seed.relay, seed.age, seed.year, seed.seed_time].join(' ')),
      })),
    };
  });

  function element(tag, text, className) {
    const node = document.createElement(tag);
    if (text !== undefined) node.textContent = text;
    if (className) node.className = className;
    return node;
  }

  function availableEvents() {
    return events.filter(event => !division.value || event.division === division.value);
  }

  function updateEventOptions() {
    const selected = eventSelect.value;
    eventSelect.replaceChildren(new Option('All events', ''));
    for (const event of availableEvents()) {
      eventSelect.add(new Option([event.number, event.title].filter(Boolean).join(' · '), event.id));
    }
    eventSelect.value = [...eventSelect.options].some(option => option.value === selected) ? selected : '';
  }

  function seedRows(seeds) {
    if (!seeds.length) return element('p', 'No seed data available.', 'psych-empty');

    const list = element('ul', undefined, 'psych-seeds');
    list.setAttribute('role', 'list');
    list.setAttribute('aria-label', 'Seeded entries');
    for (const seed of seeds) {
      const item = element('li', undefined, 'psych-seed');
      const identity = element('span');
      const details = seed.name
        ? [seed.team, seed.age ?? seed.year]
        : [seed.relay ? `Relay ${seed.relay}` : ''];
      const detail = details.filter(value => value != null && value !== '').join(' · ');
      identity.append(element('strong', seed.name || seed.team));
      if (detail) identity.append(element('span', detail, 'psych-seed-detail'));

      const rank = element('span', seed.rank, 'psych-rank');
      rank.prepend(element('span', 'Rank ', 'visually-hidden'));
      const time = element('span', seed.seed_time, 'psych-seed-time');
      time.prepend(element('span', 'Seed time ', 'visually-hidden'));
      item.append(rank, identity, time);
      list.append(item);
    }
    return list;
  }

  function eventCard(event, seeds, open) {
    const card = element('details', undefined, 'psych-event');
    const summary = element('summary');
    const heading = element('span');
    const meta = [event.number, label(seeds.length, 'entry', 'entries')].filter(Boolean).join(' · ');
    heading.append(element('span', meta, 'psych-event-meta'), element('strong', event.title));
    summary.append(heading);
    card.append(summary);
    card.open = open;

    if (open) {
      card.append(seedRows(seeds));
    } else {
      card.addEventListener('toggle', function loadRows() {
        if (!card.open) return;
        card.append(seedRows(seeds));
        card.removeEventListener('toggle', loadRows);
      });
    }
    return card;
  }

  function render() {
    const terms = normalize(search.value).split(/[\s,]+/).filter(Boolean);
    const fragment = document.createDocumentFragment();
    let eventCount = 0;
    let seedCount = 0;
    for (const event of availableEvents()) {
      if (eventSelect.value && event.id !== eventSelect.value) continue;

      const eventMatches = terms.every(term => event.searchText.includes(term));
      const seeds = eventMatches ? event.seeds : event.seeds.filter(seed =>
        terms.every(term => event.searchText.includes(term) || seed.searchText.includes(term))
      );
      if (!eventMatches && !seeds.length) continue;

      eventCount++;
      seedCount += seeds.length;
      fragment.append(eventCard(event, seeds, Boolean(eventSelect.value || terms.length)));
    }
    results.replaceChildren(fragment);
    status.textContent = eventCount
      ? `${label(eventCount, 'event', 'events')} · ${label(seedCount, 'entry', 'entries')}`
      : events.length ? 'No events match your filters.' : 'No events are available.';
  }

  const divisions = new Set(events.map(event => event.division).filter(Boolean));
  for (const name of divisions) division.add(new Option(name, name));
  division.addEventListener('change', () => {
    updateEventOptions();
    render();
  });
  eventSelect.addEventListener('change', render);
  let searchTimer;
  search.addEventListener('input', () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(render, 120);
  });

  updateEventOptions();
  render();
})();
