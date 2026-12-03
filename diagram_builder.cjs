const fs = require('fs');
const path = require('path');
const { spawnSync } = require('child_process');

function createSvgHeader(width, height, title, subTitle = "") {
    const hasSub = !!subTitle;
    const lineY = hasSub ? 72 : 54;
    return `<?xml version="1.0" encoding="UTF-8"?>
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ${width} ${height}" width="${width}" height="${height}">
  <defs>
    <marker id="arrow" viewBox="0 0 10 10" refX="9" refY="5" markerWidth="7" markerHeight="7" orient="auto-start-reverse">
      <path d="M 0 1.5 L 9 5 L 0 8.5 z" fill="#000000"/>
    </marker>
  </defs>
  <rect width="100%" height="100%" fill="#ffffff"/>
  
  <!-- Tiêu đề Lược đồ -->
  <text x="${width/2}" y="36" font-family="'Segoe UI', Arial, sans-serif" font-size="20" font-weight="bold" text-anchor="middle" fill="#000000">${title}</text>
  ${hasSub ? `<text x="${width/2}" y="58" font-family="'Segoe UI', Arial, sans-serif" font-size="13" font-weight="600" text-anchor="middle" fill="#333333">${subTitle}</text>` : ''}
  <line x1="50" y1="${lineY}" x2="${width - 50}" y2="${lineY}" stroke="#000000" stroke-width="1.5" stroke-dasharray="4,4"/>
`;
}

function startNode(cx, cy, label = "Bắt đầu") {
    return `
  <!-- Start Node -->
  <circle cx="${cx}" cy="${cy}" r="15" fill="#000000"/>
  ${label ? `<text x="${cx}" y="${cy - 20}" font-family="'Segoe UI', Arial, sans-serif" font-size="13" font-weight="bold" text-anchor="middle" fill="#000000">${label}</text>` : ''}
`;
}

function endNode(cx, cy, label = "Kết thúc") {
    return `
  <!-- End Node -->
  <circle cx="${cx}" cy="${cy}" r="16" fill="none" stroke="#000000" stroke-width="2.5"/>
  <circle cx="${cx}" cy="${cy}" r="9" fill="#000000"/>
  ${label ? `<text x="${cx}" y="${cy + 28}" font-family="'Segoe UI', Arial, sans-serif" font-size="13" font-weight="bold" text-anchor="middle" fill="#000000">${label}</text>` : ''}
`;
}

function actionBox(x, y, w, h, lines) {
    const lineHeight = 21;
    const startY = y + (h - (lines.length - 1) * lineHeight) / 2 + 5;
    const textElements = lines.map((line, idx) => 
        `<text x="${x + w/2}" y="${startY + idx * lineHeight}" font-family="'Segoe UI', Arial, sans-serif" font-size="15" font-weight="600" text-anchor="middle" fill="#000000">${line}</text>`
    ).join('\n    ');

    return `
  <!-- Action Box -->
  <rect x="${x}" y="${y}" width="${w}" height="${h}" rx="8" ry="8" fill="#ffffff" stroke="#000000" stroke-width="2"/>
  ${textElements}
`;
}

function decisionDiamond(cx, cy, halfW, halfH, lines) {
    const points = `${cx},${cy - halfH} ${cx + halfW},${cy} ${cx},${cy + halfH} ${cx - halfW},${cy}`;
    const lineHeight = 19;
    const startY = cy - ((lines.length - 1) * lineHeight) / 2 + 5;
    const textElements = lines.map((line, idx) => 
        `<text x="${cx}" y="${startY + idx * lineHeight}" font-family="'Segoe UI', Arial, sans-serif" font-size="13" font-weight="bold" text-anchor="middle" fill="#000000">${line}</text>`
    ).join('\n    ');

    return `
  <!-- Decision Diamond -->
  <polygon points="${points}" fill="#ffffff" stroke="#000000" stroke-width="2"/>
  ${textElements}
`;
}

function arrowLine(x1, y1, x2, y2, label = "", labelOffset = { x: 0, y: -6 }) {
    let labelElem = "";
    if (label) {
        const midX = (x1 + x2) / 2 + (labelOffset.x || 0);
        const midY = (y1 + y2) / 2 + (labelOffset.y || 0);
        const w = label.length * 8.5 + 14;
        labelElem = `
    <rect x="${midX - w/2}" y="${midY - 14}" width="${w}" height="20" fill="#ffffff" stroke="#000000" stroke-width="1.2" rx="4"/>
    <text x="${midX}" y="${midY}" font-family="'Segoe UI', Arial, sans-serif" font-size="12" font-weight="bold" text-anchor="middle" fill="#000000">${label}</text>`;
    }
    return `
  <line x1="${x1}" y1="${y1}" x2="${x2}" y2="${y2}" stroke="#000000" stroke-width="2" marker-end="url(#arrow)"/>${labelElem}
`;
}

function polyArrow(points, label = "", labelPos = null) {
    const pointStr = points.map(p => `${p[0]},${p[1]}`).join(' ');
    let labelElem = "";
    if (label && labelPos) {
        const w = label.length * 8.5 + 14;
        labelElem = `
    <rect x="${labelPos[0] - w/2}" y="${labelPos[1] - 14}" width="${w}" height="20" fill="#ffffff" stroke="#000000" stroke-width="1.2" rx="4"/>
    <text x="${labelPos[0]}" y="${labelPos[1]}" font-family="'Segoe UI', Arial, sans-serif" font-size="12" font-weight="bold" text-anchor="middle" fill="#000000">${label}</text>`;
    }
    return `
  <polyline points="${pointStr}" fill="none" stroke="#000000" stroke-width="2" marker-end="url(#arrow)"/>${labelElem}
`;
}

module.exports = {
    createSvgHeader,
    startNode,
    endNode,
    actionBox,
    decisionDiamond,
    arrowLine,
    polyArrow
};
