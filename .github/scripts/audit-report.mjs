// Network evidence is classified separately from configuration correctness.
export function classifyDestination(url, result, ownOrigin = 'https://holtholdings.us') {
  const source = new URL(url), host = source.hostname.replace(/^www\./, '');
  const final = result.final ? new URL(result.final) : null;
  if (result.ok) {
    if (source.hostname === 'amzn.to' && final && ['amazon.com','www.amazon.com'].includes(final.hostname) && final.pathname === '/') return {level:'inconclusive', reason:'generic-homepage'};
    return {level:'passed', reason:final && final.href !== source.href ? 'redirected' : 'http-ok'};
  }
  const protectedHost = ['payhip.com','facebook.com','instagram.com','tiktok.com','youtube.com','amazon.com','amzn.to','linktr.ee'].some(h=>host===h || host.endsWith('.'+h));
  if (protectedHost && [401,403,405,429].includes(result.status)) return {level:'inconclusive',reason:'automation-block'};
  if (result.status === 'timeout/error' && source.origin !== ownOrigin) return {level:'inconclusive',reason:'network-or-timeout'};
  // A known anti-bot host does not excuse a real 404, 410 or server error.
  return {level:'failed',reason:result.status === 'timeout/error' ? 'site-network-error' : 'http-error'};
}

const cell = value => String(value ?? '').replace(/[\r\n]+/g,' ').replaceAll('|','\\|').replaceAll('<','&lt;');
export function auditSummary({passes,failures,warnings,destinations}) {
  const lines = ['## Live site audit', '', `**Checks:** ${passes.length} passed · ${failures.length} failed · ${warnings.length} inconclusive`, '',
    'Inconclusive means automation could not establish availability or intended offer/attribution. It is not a pass or a reason to replace an affiliate URL.', '',
    '| Result | Reason | Destination | HTTP | Final destination |','| --- | --- | --- | --- | --- |'];
  for(const d of destinations.filter(d=>d.level!=='passed')) lines.push(`| ${cell(d.level)} | ${cell(d.reason)} | ${cell(d.url)} | ${cell(d.status)} | ${cell(d.final || 'unavailable')} |`);
  if(!destinations.some(d=>d.level!=='passed')) lines.push('| passed | No unresolved destinations | — | — | — |');
  if(failures.length) lines.push('', '### Failed checks', ...failures.map(f=>'- '+cell(f)));
  lines.push('', `${destinations.filter(d=>d.level==='passed').length} HTTP destinations confirmed. Counts above also include page/metadata checks; a successful redirect does not verify affiliate attribution.`, '');
  return lines.join('\n');
}
