export async function fetchHardwareCatalog(endpoint, params = {}) {
  const records = [];
  let page = 1;
  let lastPage = 1;

  do {
    const url = new URL(endpoint, window.location.origin);
    Object.entries(params).forEach(([key, value]) => {
      if (value !== null && value !== undefined && value !== '') {
        url.searchParams.set(key, value);
      }
    });
    url.searchParams.set('per_page', '100');
    url.searchParams.set('page', String(page));

    const response = await fetch(url, {
      headers: {
        Accept: 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
      },
    });

    if (!response.ok) {
      throw new Error(`Hardware API error: ${response.status}`);
    }

    const result = await response.json();
    if (!result.success || !Array.isArray(result.data) || !result.meta) {
      throw new Error(result.message || 'Unable to fetch hardware catalog.');
    }

    records.push(...result.data);
    lastPage = Number(result.meta.last_page);
    if (!Number.isInteger(lastPage) || lastPage < page) {
      throw new Error('Hardware API returned invalid pagination metadata.');
    }
    page++;
  } while (page <= lastPage);

  return records;
}
