<?php
// dashboard.php
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Helios Dashboard</title>

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>

  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      scroll-behavior: smooth;
    }

    @keyframes slideDown {
      from {
        opacity: 0;
        transform: translateY(-30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes scaleIn {
      from {
        opacity: 0;
        transform: scale(0.9);
      }
      to {
        opacity: 1;
        transform: scale(1);
      }
    }

    @keyframes shimmer {
      0% {
        background-position: -200% 0;
      }
      100% {
        background-position: 200% 0;
      }
    }

    @keyframes pulse {
      0%, 100% {
        box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.4);
      }
      50% {
        box-shadow: 0 0 0 15px rgba(255, 255, 255, 0);
      }
    }

    @keyframes glow {
      0%, 100% {
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
      }
      50% {
        box-shadow: 0 15px 60px rgba(0, 0, 0, 0.2);
      }
    }

    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-8px); }
    }

    @keyframes slideInLeft {
      from { opacity: 0; transform: translateX(-20px); }
      to { opacity: 1; transform: translateX(0); }
    }

    @keyframes slideInRight {
      from { opacity: 0; transform: translateX(20px); }
      to { opacity: 1; transform: translateX(0); }
    }

    @keyframes rotateBorder {
      0% { border-color: rgba(102, 126, 234, 0.3); }
      50% { border-color: rgba(102, 126, 234, 0.8); }
      100% { border-color: rgba(102, 126, 234, 0.3); }
    }

    @keyframes wiggle {
      0%, 100% { transform: rotate(0deg); }
      25% { transform: rotate(1deg); }
      75% { transform: rotate(-1deg); }
    }

    body {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      background-attachment: fixed;
      min-height: 100vh;
      color: #1a202c;
      overflow-x: hidden;
      position: relative;
    }

    body::before {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background:
        radial-gradient(circle at 20% 80%, rgba(120, 119, 198, 0.3) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(255, 119, 198, 0.15) 0%, transparent 50%),
        radial-gradient(circle at 40% 40%, rgba(120, 219, 226, 0.1) 0%, transparent 50%);
      pointer-events: none;
      z-index: -1;
    }

    .navbar {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border-bottom: 1px solid rgba(255, 255, 255, 0.2);
      color: #1a202c;
      padding: 24px 32px;
      font-size: 28px;
      font-weight: 800;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
      position: sticky;
      top: 0;
      z-index: 100;
      animation: slideDown 0.8s cubic-bezier(0.4, 0, 0.2, 1);
      letter-spacing: -0.5px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .navbar::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(90deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.05) 50%, rgba(255,255,255,0.1) 100%);
      background-size: 200% 100%;
      animation: shimmer 3s infinite;
      pointer-events: none;
    }

    .navbar-content {
      position: relative;
      z-index: 1;
      display: flex;
      align-items: center;
      gap: 16px;
    }

    .navbar-icon {
      width: 40px;
      height: 40px;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 20px;
      font-weight: bold;
      box-shadow: 0 4px 16px rgba(102, 126, 234, 0.3);
    }

    /* Section Navigation Bar */
    .section-nav {
      background: rgba(255, 255, 255, 0.93);
      backdrop-filter: blur(20px);
      border-bottom: 1px solid rgba(102, 126, 234, 0.15);
      padding: 16px 32px;
      position: sticky;
      top: 80px;
      z-index: 95;
      box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
      animation: slideDown 0.8s cubic-bezier(0.4, 0, 0.2, 1);
      overflow-x: auto;
      scrollbar-width: none;
    }

    .section-nav::-webkit-scrollbar {
      display: none;
    }

    .section-nav-content {
      display: flex;
      gap: 8px;
      min-width: min-content;
      margin: 0 auto;
      justify-content: center;
      flex-wrap: wrap;
    }

    .section-nav-btn {
      padding: 10px 20px;
      border: none;
      border-radius: 12px;
      background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
      color: #1a202c;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
      border: 1px solid rgba(102, 126, 234, 0.2);
      white-space: nowrap;
      letter-spacing: 0.3px;
      position: relative;
      overflow: hidden;
    }

    .section-nav-btn::before {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 0;
      height: 0;
      border-radius: 50%;
      background: rgba(102, 126, 234, 0.2);
      transform: translate(-50%, -50%);
      transition: width 0.6s, height 0.6s;
    }

    .section-nav-btn:hover::before {
      width: 300px;
      height: 300px;
    }

    .section-nav-btn:hover {
      background: linear-gradient(135deg, rgba(102, 126, 234, 0.25) 0%, rgba(118, 75, 162, 0.25) 100%);
      border-color: rgba(102, 126, 234, 0.5);
      transform: translateY(-3px);
      box-shadow: 0 12px 24px rgba(102, 126, 234, 0.2);
    }

    .section-nav-btn.active {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      border-color: transparent;
      box-shadow: 0 12px 32px rgba(102, 126, 234, 0.4);
      transform: translateY(-2px);
      position: relative;
      z-index: 1;
    }

    .section-nav-btn.active::after {
      content: '';
      position: absolute;
      bottom: -4px;
      left: 50%;
      transform: translateX(-50%);
      width: 40%;
      height: 3px;
      background: rgba(255, 255, 255, 0.8);
      border-radius: 3px;
      animation: slideInLeft 0.3s ease;
    }

    .section:nth-child(1) { animation-delay: 0.1s; }
    .section:nth-child(2) { animation-delay: 0.2s; }
    .section:nth-child(3) { animation-delay: 0.3s; }
    .section:nth-child(4) { animation-delay: 0.4s; }
    .section:nth-child(5) { animation-delay: 0.5s; }

    .card:nth-child(1) { animation-delay: 0.2s; }
    .card:nth-child(2) { animation-delay: 0.3s; }
    .card:nth-child(3) { animation-delay: 0.4s; }
    .card:nth-child(4) { animation-delay: 0.5s; }

    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 24px;
      margin-bottom: 32px;
    }

    .card {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border-radius: 20px;
      color: white;
      padding: 28px;
      min-height: 140px;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
      border: 2px solid rgba(255, 255, 255, 0.3);
      position: relative;
      cursor: pointer;
      transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
      animation: scaleIn 0.6s cubic-bezier(0.4, 0, 0.2, 1);
      overflow: hidden;
    }

    .card::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
      transition: left 0.8s ease;
    }

    .card:hover::before {
      left: 100%;
    }

    .card:hover {
      transform: translateY(-16px) scale(1.03);
      box-shadow: 0 40px 80px rgba(0, 0, 0, 0.2);
      border-color: rgba(255, 255, 255, 0.5);
    }

    .card:active {
      transform: translateY(-12px) scale(1.01);
    }

    .card-icon {
      width: 48px;
      height: 48px;
      border-radius: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 24px;
      margin-bottom: 16px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
    }

    .card-title {
      font-size: 14px;
      font-weight: 600;
      margin-bottom: 8px;
      opacity: 0.9;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .card-value {
      font-size: 42px;
      font-weight: 800;
      line-height: 1;
      margin-bottom: 4px;
      background: linear-gradient(135deg, #1a202c 0%, #2d3748 100%);
      background-clip: text;
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      animation: slideInLeft 0.6s ease backwards;
      animation-delay: 0.2s;
    }

    .card-trend {
      font-size: 12px;
      font-weight: 600;
      opacity: 0.85;
      display: flex;
      align-items: center;
      gap: 6px;
      background: rgba(34, 197, 94, 0.15);
      padding: 4px 8px;
      border-radius: 6px;
      color: #15803d;
      animation: slideInRight 0.6s ease backwards;
      animation-delay: 0.3s;
    }

    .yellow {
      background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
      border-left: 4px solid #d97706;
    }

    .yellow .card-icon {
      background: rgba(255, 255, 255, 0.2);
      color: #fbbf24;
    }

    .orange {
      background: linear-gradient(135deg, #fb923c 0%, #ea580c 100%);
      border-left: 4px solid #c2410c;
    }

    .orange .card-icon {
      background: rgba(255, 255, 255, 0.2);
      color: #fb923c;
    }

    .gray {
      background: linear-gradient(135deg, #6b7280 0%, #374151 100%);
      border-left: 4px solid #1f2937;
    }

    .gray .card-icon {
      background: rgba(255, 255, 255, 0.2);
      color: #6b7280;
    }

    .purple {
      background: linear-gradient(135deg, #a855f7 0%, #7c3aed 100%);
      border-left: 4px solid #6d28d9;
    }

    .purple .card-icon {
      background: rgba(255, 255, 255, 0.2);
      color: #a855f7;
    }

    .section {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border-radius: 20px;
      padding: 32px;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
      margin-bottom: 32px;
      backdrop-filter: blur(20px);
      border: 2px solid rgba(255, 255, 255, 0.3);
      animation: fadeInUp 0.8s cubic-bezier(0.4, 0, 0.2, 1);
      transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
      position: relative;
      overflow: hidden;
    }

    .section::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
      animation: slideInLeft 0.8s ease;
    }

    .section:hover {
      box-shadow: 0 40px 80px rgba(0, 0, 0, 0.15);
      transform: translateY(-4px);
      border-color: rgba(102, 126, 234, 0.3);
    }

    .section-title {
      font-size: 32px;
      font-weight: 800;
      margin-bottom: 24px;
      background: linear-gradient(135deg, #1a202c 0%, #2d3748 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .section-title::before {
      content: '';
      width: 6px;
      height: 32px;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border-radius: 3px;
      flex-shrink: 0;
    }

    .chart-subtitle {
      font-size: 18px;
      font-weight: 800;
      margin-bottom: 16px;
      color: #1f3550;
      display: flex;
      align-items: center;
    }

    .chart-subtitle::before {
      content: '';
      display: inline-block;
      width: 4px;
      height: 20px;
      background: linear-gradient(135deg, #8f4fe3, #b45cff);
      border-radius: 2px;
      margin-right: 10px;
    }

    .grid-2 {
      display: grid;
      grid-template-columns: 1.8fr 1fr;
      gap: 24px;
      align-items: start;
    }

    .summary-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 24px;
    }

    .segment-grid {
      display: grid;
      grid-template-columns: 1fr 1.4fr;
      gap: 24px;
      align-items: start;
    }

    .top-products-grid {
      display: grid;
      grid-template-columns: 1.2fr 0.8fr;
      gap: 24px;
      align-items: start;
    }

    .chart-box {
      border: 2px solid rgba(255, 255, 255, 0.2);
      border-radius: 24px;
      padding: 32px;
      background: rgba(255, 240, 245, 0.98);
      backdrop-filter: blur(20px);
      box-shadow:
        0 8px 32px rgba(0, 0, 0, 0.08),
        0 2px 8px rgba(0, 0, 0, 0.04),
        inset 0 1px 0 rgba(255, 255, 255, 0.8);
      transition: all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
      position: relative;
      overflow: hidden;
      min-height: 400px;
      display: flex;
      flex-direction: column;
    }

    .chart-box::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 3px;
      background: linear-gradient(90deg,
        #667eea 0%,
        #764ba2 25%,
        #f093fb 50%,
        #f5576c 75%,
        #4facfe 100%);
      border-radius: 24px 24px 0 0;
      animation: slideInLeft 0.8s ease;
    }

    .chart-box::after {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: radial-gradient(
        circle,
        rgba(102, 126, 234, 0.05) 0%,
        transparent 50%
      );
      pointer-events: none;
      transition: all 0.8s ease;
    }

    .chart-box:hover {
      transform: translateY(-12px) scale(1.02);
      box-shadow:
        0 28px 80px rgba(0, 0, 0, 0.15),
        0 12px 32px rgba(102, 126, 234, 0.12),
        inset 0 1px 0 rgba(255, 255, 255, 0.9);
      border-color: rgba(102, 126, 234, 0.3);
    }

    .chart-box:hover::after {
      top: -30%;
      left: -30%;
      opacity: 1;
    }

    .timing-chart-box {
      min-height: 850px;
    }

    .timing-chart-content {
      justify-content: space-between;
    }

    .chart-content {
      flex: 1;
      display: flex;
      flex-direction: column;
      position: relative;
      z-index: 1;
      animation: fadeInUp 0.8s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .legend-content {
      flex: 1;
      display: flex;
      flex-direction: column;
      gap: 16px;
      animation: fadeInUp 0.8s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .overview-wrapper {
      height: 420px;
      width: 100%;
      position: relative;
      border-radius: 16px;
      overflow: hidden;
      background: linear-gradient(135deg, rgba(255, 255, 255, 0.8) 0%, rgba(248, 250, 252, 0.9) 100%);
      border: 1px solid rgba(226, 232, 240, 0.5);
      box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.02);
    }

    .segment-chart-wrap {
      height: 380px;
      width: 100%;
      position: relative;
      border-radius: 16px;
      overflow: hidden;
      background: linear-gradient(135deg, rgba(255, 255, 255, 0.8) 0%, rgba(248, 250, 252, 0.9) 100%);
      border: 1px solid rgba(226, 232, 240, 0.5);
      box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.02);
    }

    .revenue-wrap {
      height: 480px;
      width: 100%;
      position: relative;
      border-radius: 16px;
      overflow: hidden;
      background: linear-gradient(135deg, rgba(255, 255, 255, 0.8) 0%, rgba(248, 250, 252, 0.9) 100%);
      border: 1px solid rgba(226, 232, 240, 0.5);
      box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.02);
    }

    .revenue-highlight {
      min-height: 420px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      background: linear-gradient(135deg, rgba(102, 126, 234, 0.08) 0%, rgba(118, 75, 162, 0.08) 100%);
      border-radius: 20px;
      border: 2px solid rgba(102, 126, 234, 0.15);
      transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
      overflow: hidden;
      backdrop-filter: blur(10px);
    }

    .revenue-highlight::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: radial-gradient(
        circle,
        rgba(102, 126, 234, 0.08) 0%,
        transparent 50%
      );
      animation: float 8s ease-in-out infinite;
      pointer-events: none;
    }

    .revenue-highlight:hover {
      box-shadow: 0 24px 48px rgba(102, 126, 234, 0.15);
      border-color: rgba(102, 126, 234, 0.25);
      background: linear-gradient(135deg, rgba(102, 126, 234, 0.12) 0%, rgba(118, 75, 162, 0.12) 100%);
    }

    .revenue-value {
      font-size: 72px;
      font-weight: 900;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-bottom: 12px;
      animation: glow 3s ease-in-out infinite;
      position: relative;
      z-index: 1;
    }

    .summary-list {
      border: 2px solid #e5e7eb;
      border-radius: 16px;
      overflow: hidden;
      background: linear-gradient(135deg, #ffffff 0%, #f9fafb 100%);
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .summary-list:hover {
      border-color: #8f4fe3;
      box-shadow: 0 8px 32px rgba(143, 79, 227, 0.1);
    }

    .summary-row {
      display: flex;
      justify-content: space-between;
      padding: 16px 18px;
      border-bottom: 1px solid #edf0f2;
      font-size: 16px;
      transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
      border-radius: 8px;
      margin: 0 4px;
    }

    .summary-row:hover {
      background: linear-gradient(90deg, rgba(143, 79, 227, 0.08), transparent);
      padding-left: 26px;
      border-left: 4px solid rgba(143, 79, 227, 0.6);
      box-shadow: inset 0 2px 8px rgba(143, 79, 227, 0.05);
    }

    .summary-row:last-child {
      border-bottom: none;
    }

    .summary-label {
      color: #374151;
      font-weight: 600;
      font-size: 15px;
    }

    .summary-value {
      font-weight: 800;
      color: #111827;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      background-clip: text;
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .insight-box {
      border: 2px solid #c7d2fe;
      background: linear-gradient(135deg, #eef2ff 0%, #e0e7ff 100%);
      border-radius: 16px;
      padding: 24px;
      font-size: 16px;
      line-height: 1.9;
      color: #334155;
      transition: all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
      position: relative;
      overflow: hidden;
    }

    .insight-box::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 3px;
      background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
      animation: slideInLeft 0.8s ease;
    }

    .insight-box:hover {
      border-color: #a5b4fc;
      box-shadow: 0 12px 32px rgba(99, 102, 241, 0.18);
      transform: translateY(-4px);
      background: linear-gradient(135deg, #f0f4ff 0%, #e8ecff 100%);
    }

    .highlight-card {
      border-radius: 18px;
      padding: 20px 24px;
      font-size: 16px;
      font-weight: 700;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 12px;
      transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
      border: 2px solid;
      cursor: pointer;
      position: relative;
      overflow: hidden;
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
    }

    .highlight-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.8), transparent);
      transition: left 0.8s ease;
    }

    .highlight-card:hover::before {
      left: 100%;
    }

    .highlight-card:hover {
      transform: translateY(-8px) scale(1.03) rotateX(2deg);
      box-shadow: 0 24px 48px rgba(0, 0, 0, 0.18);
      border-color: rgba(0, 0, 0, 0.2);
    }

    .highlight-card:active {
      transform: translateY(-4px) scale(1.01);
    }

    .highlight-green {
      background: linear-gradient(135deg, rgba(34, 197, 94, 0.1) 0%, rgba(22, 163, 74, 0.1) 100%);
      border-color: rgba(34, 197, 94, 0.3);
      color: #15803d;
    }

    .highlight-green:hover {
      box-shadow: 0 12px 32px rgba(34, 197, 94, 0.2);
      border-color: rgba(34, 197, 94, 0.5);
    }

    .highlight-blue {
      background: linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, rgba(37, 99, 235, 0.1) 100%);
      border-color: rgba(59, 130, 246, 0.3);
      color: #1d4ed8;
    }

    .highlight-blue:hover {
      box-shadow: 0 12px 32px rgba(59, 130, 246, 0.2);
      border-color: rgba(59, 130, 246, 0.5);
    }

    .highlight-purple {
      background: linear-gradient(135deg, rgba(147, 51, 234, 0.1) 0%, rgba(124, 58, 237, 0.1) 100%);
      border-color: rgba(147, 51, 234, 0.3);
      color: #7c2d12;
    }

    .highlight-purple:hover {
      box-shadow: 0 12px 32px rgba(147, 51, 234, 0.2);
      border-color: rgba(147, 51, 234, 0.5);
    }

    .rtl-text {
      direction: rtl;
      text-align: right;
      font-family: Tahoma, Arial, sans-serif;
      font-size: 16px;
      font-weight: 700;
    }

    .top-products-grid {
      display: grid;
      grid-template-columns: 1.15fr 0.85fr;
      gap: 18px;
      align-items: center;
    }

    .doughnut-wrap {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 550px;
      width: 100%;
      position: relative;
      border-radius: 16px;
      overflow: hidden;
      background: linear-gradient(135deg, rgba(255, 255, 255, 0.8) 0%, rgba(248, 250, 252, 0.9) 100%);
      border: 1px solid rgba(226, 232, 240, 0.5);
      box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.02);
    }

    .doughnut-box {
      width: 100%;
      max-width: 550px;
      height: 100%;
      max-height: 550px;
      position: relative;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .legend-box {
      border: 1px solid rgba(255, 255, 255, 0.15);
      background: rgba(255, 255, 255, 0.98);
      border-radius: 20px;
      padding: 28px;
      font-size: 16px;
      min-height: 400px;
      backdrop-filter: blur(20px);
      box-shadow:
        0 8px 32px rgba(0, 0, 0, 0.08),
        inset 0 1px 0 rgba(255, 255, 255, 0.8);
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      display: flex;
      flex-direction: column;
    }

    .legend-box:hover {
      border-color: rgba(102, 126, 234, 0.2);
      box-shadow:
        0 16px 40px rgba(0, 0, 0, 0.1),
        0 4px 16px rgba(102, 126, 234, 0.08),
        inset 0 1px 0 rgba(255, 255, 255, 0.9);
    }

    .legend-content {
      flex: 1;
      display: flex;
      flex-direction: column;
      gap: 16px;
    }

    .legend-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 16px;
      padding: 16px 18px;
      border-bottom: 1px solid rgba(226, 232, 240, 0.5);
      border-radius: 12px;
      background: rgba(248, 250, 252, 0.5);
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      backdrop-filter: blur(5px);
    }

    .legend-row:hover {
      background: rgba(102, 126, 234, 0.05);
      transform: translateX(4px);
      box-shadow: 0 4px 12px rgba(102, 126, 234, 0.1);
    }

    .legend-row:last-child {
      border-bottom: none;
    }

    .legend-left {
      display: flex;
      align-items: center;
      gap: 12px;
      max-width: 75%;
      flex: 1;
    }

    .legend-color {
      width: 20px;
      height: 20px;
      border-radius: 50%;
      flex-shrink: 0;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
      border: 2px solid rgba(255, 255, 255, 0.8);
    }

    .legend-name {
      font-size: 16px;
      font-weight: 600;
      color: #1a202c;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .legend-value {
      font-size: 18px;
      font-weight: 700;
      white-space: nowrap;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .orders-table-wrapper {
      max-height: 680px;
      overflow-y: auto;
      overflow-x: auto;
      border: 1px solid rgba(255, 255, 255, 0.15);
      border-radius: 20px;
      background: rgba(255, 255, 255, 0.98);
      backdrop-filter: blur(20px);
      box-shadow:
        0 8px 32px rgba(0, 0, 0, 0.08),
        inset 0 1px 0 rgba(255, 255, 255, 0.8);
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .orders-table-wrapper:hover {
      border-color: rgba(102, 126, 234, 0.2);
      box-shadow:
        0 16px 40px rgba(0, 0, 0, 0.1),
        0 4px 16px rgba(102, 126, 234, 0.08),
        inset 0 1px 0 rgba(255, 255, 255, 0.9);
    }

    .segment-cards {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 12px;
      margin-bottom: 16px;
    }

    .segment-card {
      border-radius: 18px;
      padding: 24px;
      color: white;
      min-height: 120px;
      box-shadow: 0 12px 32px rgba(0,0,0,0.15);
      cursor: pointer;
      transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
      border: 2px solid rgba(255, 255, 255, 0.3);
      position: relative;
      overflow: hidden;
      animation: scaleIn 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .segment-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
      transition: left 0.8s ease;
    }

    .segment-card:hover::before {
      left: 100%;
    }

    .segment-card:hover {
      transform: translateY(-12px) scale(1.04);
      box-shadow: 0 28px 56px rgba(0,0,0,0.28);
      border-color: rgba(255, 255, 255, 0.5);
    }

    .segment-card:active {
      transform: translateY(-8px) scale(1.02);
    }

    .segment-card-title {
      font-size: 18px;
      font-weight: 800;
      margin-bottom: 16px;
      color: rgba(255,255,255,0.96);
      text-transform: uppercase;
      letter-spacing: 0.5px;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .segment-card-title::before {
      content: '';
      width: 4px;
      height: 20px;
      background: rgba(255, 255, 255, 0.6);
      border-radius: 2px;
    }

    .segment-card-value {
      font-size: 40px;
      font-weight: 900;
      line-height: 1.1;
    }

    .seg-dormant {
      background: linear-gradient(135deg, #64748b 0%, #475569 100%);
      border-left: 4px solid #334155;
    }

    .seg-low {
      background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
      border-left: 4px solid #92400e;
    }

    .seg-mid {
      background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
      border-left: 4px solid #6d28d9;
    }

    .seg-vip {
      background: linear-gradient(135deg, #059669 0%, #047857 100%);
      border-left: 4px solid #065f46;
    }

    .recommendation-list {
      border: 2px solid #cbd5e1;
      background: linear-gradient(135deg, #f8fafc 0%, #ecf0f5 100%);
      border-radius: 16px;
      padding: 20px 22px;
      margin-top: 16px;
      line-height: 1.8;
      color: #1f2937;
      font-size: 16px;
      font-weight: 600;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .recommendation-list:hover {
      border-color: #8f4fe3;
      box-shadow: 0 8px 32px rgba(143, 79, 227, 0.1);
    }

    .recommendation-box {
      border: 2px solid #dbeafe;
      background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
      border-radius: 16px;
      padding: 18px;
      margin: 16px 0;
      color: #1e3a8a;
      font-size: 16px;
      font-weight: 600;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .recommendation-box:hover {
      border-color: #667eea;
      box-shadow: 0 8px 32px rgba(102, 126, 234, 0.15);
      background: linear-gradient(135deg, #f2f8ff 0%, #e6f0ff 100%);
    }

    .timing-recommendation-box {
      padding: 40px;
      min-height: 500px;
    }

    .time-metric-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 12px;
    }

    .time-metric-card {
      background: white;
      border: 1px solid rgba(148, 163, 184, 0.25);
      border-radius: 14px;
      padding: 14px 16px;
      display: flex;
      flex-direction: column;
      gap: 6px;
      min-height: 120px;
      box-shadow: 0 8px 20px rgba(148, 163, 184, 0.08);
    }

    .time-metric-label {
      color: #475569;
      font-size: 13px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.02em;
    }

    .time-metric-value {
      font-size: 20px;
      font-weight: 800;
      color: #0f172a;
    }

    .timing-comparison {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 32px;
      padding: 24px 0;
    }

    .timing-section {
      display: flex;
      flex-direction: column;
      gap: 20px;
    }

    .timing-section-title {
      font-size: 14px;
      font-weight: 700;
      color: #475569;
      text-align: center;
      text-transform: uppercase;
      letter-spacing: 0.02em;
    }

    .recommendation-short-note {
      margin-top: 20px;
      color: #475569;
      font-size: 14px;
      line-height: 1.6;
      padding-top: 8px;
      border-top: 1px solid rgba(148, 163, 184, 0.18);
    }

    .recommendation-list {
      border: 2px solid #cbd5e1;
      background: linear-gradient(135deg, #f8fafc 0%, #ecf0f5 100%);
      border-radius: 16px;
      padding: 20px 22px;
      margin-top: 16px;
      line-height: 1.8;
      color: #1f2937;
      font-size: 16px;
      font-weight: 600;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .recommendation-list:hover {
      border-color: #8f4fe3;
      box-shadow: 0 8px 32px rgba(143, 79, 227, 0.1);
    }

    .recommendation-items {
      display: grid;
      gap: 14px;
      margin-top: 12px;
    }

    .recommendation-card {
      background: white;
      border: 1px solid rgba(148, 163, 184, 0.25);
      border-radius: 16px;
      padding: 18px 20px;
      display: grid;
      gap: 10px;
      box-shadow: 0 10px 24px rgba(148, 163, 184, 0.12);
    }

    .recommendation-card-title {
      font-size: 16px;
      font-weight: 800;
      color: #111827;
    }

    .recommendation-card-meta {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
      color: #475569;
      font-size: 14px;
    }

    .recommendation-card-meta span {
      font-weight: 600;
    }

    .recommendation-actions {
      margin: 0;
      padding: 0;
      list-style: none;
      display: grid;
      gap: 12px;
      margin-top: 12px;
      color: #1f2937;
    }

    .recommendation-actions li {
      background: #eef2ff;
      border: 1px solid rgba(99, 102, 241, 0.18);
      padding: 14px 16px;
      border-radius: 14px;
      font-size: 15px;
      font-weight: 700;
      color: #1e3a8a;
    }

    .recommendation-empty {
      color: #475569;
      font-weight: 600;
      padding: 14px 0;
    }

    .recommendation-title {
      font-size: 18px;
      font-weight: 800;
      margin-bottom: 12px;
      color: #1f3550;
      display: flex;
      align-items: center;
    }

    .recommendation-title::before {
      content: '';
      display: inline-block;
      width: 4px;
      height: 24px;
      background: linear-gradient(135deg, #8f4fe3, #b45cff);
      border-radius: 2px;
      margin-right: 10px;
    }

    .recommendation-list:hover {
      border-color: #8f4fe3;
    }

    .recommendation-title {
      font-size: 18px;
      font-weight: 800;
      margin-bottom: 12px;
      color: #1f3550;
      display: flex;
      align-items: center;
    }

    .recommendation-title::before {
      content: '';
      display: inline-block;
      width: 4px;
      height: 24px;
      background: linear-gradient(135deg, #8f4fe3, #b45cff);
      border-radius: 2px;
      margin-right: 10px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      font-size: 16px;
      background: white;
    }

    thead th {
      position: sticky;
      top: 0;
      background: linear-gradient(135deg, #1f3550 0%, #2d5080 100%);
      color: white;
      text-align: left;
      padding: 15px 16px;
      z-index: 2;
      font-size: 15px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      box-shadow: 0 4px 12px rgba(31, 53, 80, 0.15);
    }

    tbody td {
      padding: 15px 16px;
      border-bottom: 1px solid #eceff3;
      white-space: nowrap;
      font-size: 15px;
    }

    tbody tr {
      transition: all 0.3s ease;
    }

    tbody tr:hover {
      background: linear-gradient(90deg, rgba(143, 79, 227, 0.08), transparent);
    }

    tbody tr:nth-child(even) {
      background: #f8fafc;
    }

    tbody tr:nth-child(even):hover {
      background: linear-gradient(90deg, rgba(143, 79, 227, 0.08), #f8fafc);
    }

    .small-note {
      margin-top: 12px;
      font-size: 13px;
      color: #6b7280;
      font-weight: 500;
    }

    @media (max-width: 1150px) {
      .cards {
        grid-template-columns: repeat(2, 1fr);
      }
      .grid-2, .summary-grid, .highlights, .top-products-grid, .segment-grid {
        grid-template-columns: 1fr;
        gap: 20px;
      }
      .segment-cards {
        grid-template-columns: repeat(2, 1fr);
      }
      .doughnut-box {
        width: 100%;
        max-width: 400px;
        height: 400px;
      }
      .doughnut-wrap {
        height: 450px;
      }
      .chart-box {
        padding: 24px;
        min-height: 350px;
      }
    }

    @media (max-width: 700px) {
      .cards, .segment-cards {
        grid-template-columns: 1fr;
      }
      .section-title {
        font-size: 24px;
      }
      .card-value {
        font-size: 32px;
      }
      .revenue-value {
        font-size: 52px;
      }
      .container {
        width: 95%;
        margin: 20px auto 32px;
        padding: 0 8px;
      }
      .card {
        padding: 20px;
        min-height: 120px;
      }
      .section {
        padding: 24px 20px;
        margin-bottom: 24px;
      }
      .chart-box {
        padding: 20px;
        min-height: 300px;
      }
      .doughnut-wrap {
        height: 350px;
      }
      .doughnut-box {
        max-width: 300px;
        height: 300px;
      }
      .overview-wrapper,
      .segment-chart-wrap,
      .revenue-wrap {
        height: 300px;
      }
      .revenue-highlight {
        min-height: 300px;
      }
    }

    @media (max-width: 480px) {
      .navbar {
        padding: 16px 20px;
      }
      .navbar-content span {
        font-size: 20px;
      }
      .section-title {
        font-size: 20px;
        margin-bottom: 16px;
      }
      .chart-subtitle {
        font-size: 16px;
      }
      .card-title {
        font-size: 12px;
      }
      .card-value {
        font-size: 28px;
      }
      .revenue-value {
        font-size: 40px;
      }
      .chart-box {
        padding: 16px;
        border-radius: 16px;
      }
      .legend-box {
        padding: 20px;
        min-height: 300px;
      }
    }
  
    /* Soft light pink background override for all dashboard sections */
    .section {
      background: rgba(255, 241, 246, 0.96) !important;
      border-color: rgba(244, 114, 182, 0.28) !important;
    }

    .chart-box {
      background: rgba(255, 247, 250, 0.98) !important;
      border-color: rgba(244, 114, 182, 0.24) !important;
    }

    .summary-list,
    .legend-box,
    .orders-table-wrapper,
    .recommendation-list {
      background: rgba(255, 250, 252, 0.98) !important;
      border-color: rgba(244, 114, 182, 0.25) !important;
    }

    .recommendation-box,
    .insight-box {
      background: linear-gradient(135deg, #fff1f7 0%, #ffe4ef 100%) !important;
      border-color: rgba(236, 72, 153, 0.28) !important;
    }

    .revenue-highlight {
      background: linear-gradient(135deg, rgba(255, 228, 239, 0.72) 0%, rgba(252, 231, 243, 0.50) 100%) !important;
      border-color: rgba(236, 72, 153, 0.24) !important;
    }

    .time-metric-card,
    .recommendation-card {
      background: rgba(255, 255, 255, 0.92) !important;
      border-color: rgba(244, 114, 182, 0.28) !important;
    }

  </style>
</head>
<body>
  <div class="navbar">
    <div class="navbar-content">
      <div class="navbar-icon">📊</div>
      <span>Tableau de Bord Helios</span>
    </div>
  </div>

  <!-- Section Navigation Bar -->
  <div class="section-nav">
    <div class="section-nav-content">
      <button class="section-nav-btn active" onclick="scrollToSection('analytics')">📊 Aperçu Analytique</button>
      <button class="section-nav-btn" onclick="scrollToSection('summary')">📋 Résumé & Insights</button>
      <button class="section-nav-btn" onclick="scrollToSection('highlights')">⭐ Points Forts</button>
      <button class="section-nav-btn" onclick="scrollToSection('recommendations')">🤖 Recommandations</button>
      <button class="section-nav-btn" onclick="scrollToSection('segmentation')">👥 Segmentation</button>
      <button class="section-nav-btn" onclick="scrollToSection('cohorts')">📈 Cohortes</button>
      <button class="section-nav-btn" onclick="scrollToSection('products')">📦 Produits</button>
      <button class="section-nav-btn" onclick="scrollToSection('revenue')">💰 Chiffre d'Affaires</button>
      <button class="section-nav-btn" onclick="scrollToSection('orders')">🛒 Commandes</button>
    </div>
  </div>

  <div class="container">
    <div class="cards">
      <div class="card yellow">
        <div class="card-icon">📦</div>
        <div class="card-title">Total des Produits</div>
        <div class="card-value" id="totalProducts">0</div>
        <div class="card-trend">↗️ +12%</div>
      </div>
      <div class="card orange">
        <div class="card-icon">👥</div>
        <div class="card-title">Total des Clients</div>
        <div class="card-value" id="totalCustomers">0</div>
        <div class="card-trend">↗️ +8%</div>
      </div>
      <div class="card gray">
        <div class="card-icon">🛒</div>
        <div class="card-title">Total des Commandes</div>
        <div class="card-value" id="totalOrders">0</div>
        <div class="card-trend">↗️ +15%</div>
      </div>
      <div class="card purple">
        <div class="card-icon">💰</div>
        <div class="card-title">Chiffre d'Affaires Total</div>
        <div class="card-value" id="totalRevenue">0 DT</div>
        <div class="card-trend">↗️ +22%</div>
      </div>
    </div>

    <div class="section" id="analytics">
      <div class="section-title">Aperçu Analytique</div>
      <div class="grid-2">
        <div class="chart-box">
          <div class="chart-content">
            <div class="chart-subtitle">Comptes Système</div>
            <div class="overview-wrapper">
              <canvas id="overviewChart"></canvas>
            </div>
            <div class="small-note">Résumé des produits, clients et commandes.</div>
          </div>
        </div>

        <div class="chart-box revenue-highlight">
          <div class="chart-subtitle">Point Fort du Chiffre d'Affaires</div>
          <div class="revenue-value" id="revenueHighlight">0 DT</div>
          <div style="font-size:16px;font-weight:700;">Chiffre d'Affaires Total</div>
        </div>
      </div>
    </div>

    <div class="section" id="summary">
      <div class="section-title">Résumé Rapide & Insights</div>
      <div class="summary-grid">
        <div class="summary-list">
          <div class="summary-row">
            <span class="summary-label">Produits en catalogue</span>
            <span class="summary-value" id="summaryProducts">0</span>
          </div>
          <div class="summary-row">
            <span class="summary-label">Clients enregistrés</span>
            <span class="summary-value" id="summaryCustomers">0</span>
          </div>
          <div class="summary-row">
            <span class="summary-label">Total des commandes</span>
            <span class="summary-value" id="summaryOrders">0</span>
          </div>
          <div class="summary-row">
            <span class="summary-label">Chiffre d'affaires généré</span>
            <span class="summary-value" id="summaryRevenue">0 DT</span>
          </div>
        </div>

        <div class="insight-box" id="insightsBox">Chargement des insights...</div>
      </div>
    </div>

    <div class="section" id="highlights">
      <div class="section-title">Points Forts</div>
      <div class="highlights">
        <div class="highlight-card highlight-green">
          <span id="topProductLabel" class="rtl-text">Produit le Plus Vendu: -</span>
          <span id="topProductSold">Vendu: 0</span>
        </div>

        <div class="highlight-card highlight-blue">
          <span id="topRevenueProductLabel" class="rtl-text">Produit à Plus Haut Revenu: -</span>
          <span id="topRevenueProductValue">0 DT</span>
        </div>

        <div class="highlight-card highlight-purple">
          <span id="bestCustomerLabel">Meilleur Client: -</span>
          <span id="bestCustomerSpent">Dépensé: 0 DT</span>
        </div>
      </div>
    </div>

    <div class="section" id="recommendations">
      <div class="section-title">Recommandations Automatisées</div>
      <div class="grid-2">
        <div class="chart-box timing-chart-box">
          <div class="chart-content timing-chart-content">
            <div class="chart-subtitle">Meilleur moment pour campagne</div>
            <div class="recommendation-box timing-recommendation-box">
              <div class="timing-comparison">
                <div class="timing-section">
                  <div class="timing-section-title">Timing Statistique</div>
                  <div class="time-metric-grid">
                    <div class="time-metric-card">
                      <div class="time-metric-label">Jour</div>
                      <div class="time-metric-value" id="statBestDay">-</div>
                    </div>
                    <div class="time-metric-card">
                      <div class="time-metric-label">Heure</div>
                      <div class="time-metric-value" id="statBestHour">-</div>
                    </div>
                    <div class="time-metric-card">
                      <div class="time-metric-label">Combo</div>
                      <div class="time-metric-value" id="statBestCombo">-</div>
                    </div>
                  </div>
                </div>
                <div class="timing-section">
                  <div class="timing-section-title">Timing ML Prédit</div>
                  <div class="time-metric-grid">
                    <div class="time-metric-card">
                      <div class="time-metric-label">Jour</div>
                      <div class="time-metric-value" id="mlBestDay">-</div>
                    </div>
                    <div class="time-metric-card">
                      <div class="time-metric-label">Heure</div>
                      <div class="time-metric-value" id="mlBestHour">-</div>
                    </div>
                    <div class="time-metric-card">
                      <div class="time-metric-label">Revenu</div>
                      <div class="time-metric-value" id="mlPredictedRevenue">-</div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="recommendation-short-note">Le modèle combine l'historique des commandes avec les variables jour, heure et mois pour estimer le meilleur créneau.</div>
            </div>
            <div class="small-note">Suggestions basées sur l'analyse historique et les prédictions ML.</div>
          </div>
        </div>

        <div class="chart-box">
          <div class="chart-content">
            <div class="chart-subtitle">Produits et actions recommandés</div>
            <div class="recommendation-list" id="recoTopProductsList">
              <div class="recommendation-title">Top produits recommandés</div>
              <div class="recommendation-items" id="recoTopProductsItems">Chargement des recommandations produits...</div>
            </div>
            <div class="recommendation-list" id="recoProductsNoteList">
              <div class="recommendation-title">Actions recommandées</div>
              <ul class="recommendation-actions" id="recoProductsActions"></ul>
            </div>
            <div class="small-note">Suggestions basées sur les meilleures ventes et les potentiels de promotion.</div>
          </div>
        </div>
      </div>
    </div>

    <div class="section" id="segmentation">
      <div class="section-title">Segmentation Clientèle (ML - RFM + KMeans)</div>

      <div class="segment-cards">
        <div class="segment-card seg-dormant">
          <div class="segment-card-title">Clients Dormants</div>
          <div class="segment-card-value" id="dormantCount">0</div>
        </div>
        <div class="segment-card seg-low">
          <div class="segment-card-title">Clients à Faible Valeur</div>
          <div class="segment-card-value" id="lowValueCount">0</div>
        </div>
        <div class="segment-card seg-mid">
          <div class="segment-card-title">Clients à Valeur Moyenne</div>
          <div class="segment-card-value" id="midValueCount">0</div>
        </div>
        <div class="segment-card seg-vip">
          <div class="segment-card-title">VIP Inactive Clients</div>
          <div class="segment-card-value" id="vipInactiveCount">0</div>
        </div>
      </div>

      <div class="segment-grid">
        <div class="chart-box">
          <div class="chart-content">
            <div class="chart-subtitle">Distribution des Segments</div>
            <div class="segment-chart-wrap">
              <canvas id="segmentsChart"></canvas>
            </div>
            <div class="recommendation-list" id="segmentRecommendations">
              Chargement des recommandations de segments...
            </div>
          </div>
        </div>

        <div class="chart-box">
          <div class="chart-subtitle">Principaux Clients Segmentés</div>
          <div class="orders-table-wrapper" style="max-height: 420px;">
            <table>
              <thead>
                <tr>
                  <th>Client</th>
                  <th>Segment</th>
                  <th>Récence</th>
                  <th>Fréquence</th>
                  <th>Monétaire</th>
                </tr>
              </thead>
              <tbody id="segmentsTableBody"></tbody>
            </table>
          </div>
          <div class="small-note">Affichage des 20 premières lignes de segmentation client.</div>
        </div>
      </div>
    </div>

    <div class="section" id="cohorts">
      <div class="section-title">Analyse des Cohortes</div>

      <div class="segment-grid">
        <div class="chart-box">
          <div class="chart-content">
            <div class="chart-subtitle">Nouveaux Clients par Cohorte Mensuelle (12 Derniers Mois)</div>
            <div class="segment-chart-wrap">
              <canvas id="cohortChart"></canvas>
            </div>
            <div class="small-note">La colonne 0 représente les clients dans leur premier mois d'achat.</div>
          </div>
        </div>

        <div class="chart-box">
          <div class="chart-subtitle">Tableau des Cohortes</div>
          <div class="orders-table-wrapper" style="max-height: 420px;">
            <table>
              <thead>
                <tr>
                  <th>Mois de Cohorte</th>
                  <th>Index</th>
                  <th>Nombre de Clients</th>
                </tr>
              </thead>
              <tbody id="cohortTableBody"></tbody>
            </table>
          </div>
          <div class="small-note">Affichage des 20 dernières lignes de cohorte.</div>
        </div>
      </div>
    </div>

    <div class="section" id="products">
      <div class="section-title">Produits les Plus Vendus</div>
      <div class="top-products-grid">
        <div class="chart-box">
          <div class="chart-content">
            <div class="chart-subtitle">Produits les Plus Vendus</div>
            <div class="doughnut-wrap">
              <div class="doughnut-box">
                <canvas id="topProductsChart"></canvas>
              </div>
            </div>
            <div class="small-note">le nombre à l'intérieur de chaque tranche est la quantité vendue.</div>
          </div>
        </div>

        <div class="chart-box">
          <div class="chart-content">
            <div class="chart-subtitle">Légende</div>
            <div id="topProductsLegend" class="legend-box"></div>
          </div>
        </div>
      </div>
    </div>

    <div class="section" id="revenue">
      <div class="section-title">Chiffre d'Affaires par Produit</div>
      <div class="chart-box">
        <div class="chart-content">
          <div class="chart-subtitle">Top 6 produits par chiffre d'affaires</div>
          <div class="revenue-wrap">
            <canvas id="revenueChart"></canvas>
          </div>
          <div class="small-note">Affichage uniquement des 6 meilleurs produits par chiffre d'affaires pour un graphique plus clair.</div>
        </div>
      </div>
    </div>

    <div class="section" id="orders">
      <div class="section-title">Tableau des Commandes</div>
      <div class="orders-table-wrapper">
        <table id="ordersTable">
          <thead>
            <tr>
              <th>ID Commande</th>
              <th>Client</th>
              <th>Produit</th>
              <th>Quantité</th>
              <th>Prix Unitaire</th>
              <th>Sous-Total</th>
            </tr>
          </thead>
          <tbody id="ordersTableBody"></tbody>
        </table>
      </div>
      <div class="small-note">Affichage des 30 premières lignes de commande avec défilement.</div>
    </div>
  </div>

  <script>
    Chart.register(ChartDataLabels);

    const apiBase = "backend";
    let overviewChartInstance = null;
    let topProductsChartInstance = null;
    let revenueChartInstance = null;
    let segmentsChartInstance = null;
    let cohortChartInstance = null;

    function formatDT(value) {
      const num = Number(value || 0);
      return num.toFixed(2) + " DT";
    }

    function escapeHtml(str) {
      return String(str ?? "")
        .replaceAll("&", "&amp;")
        .replaceAll("<", "&lt;")
        .replaceAll(">", "&gt;")
        .replaceAll('"', "&quot;")
        .replaceAll("'", "&#039;");
    }

    async function fetchJson(url) {
      const res = await fetch(url);
      if (!res.ok) throw new Error("HTTP error " + res.status);
      return res.json();
    }

    function buildInsights(kpis, topProducts, revenueProducts, bestCustomer) {
      const topProduct = topProducts?.[0];
      const highestRevenue = revenueProducts?.[0];
      const avgOrderValue = Number(kpis.total_orders) > 0
        ? Number(kpis.total_revenue) / Number(kpis.total_orders)
        : 0;

      return `
        <div>Le produit le plus vendu est <strong>${escapeHtml(topProduct?.name || "-")}</strong> avec <strong>${escapeHtml(topProduct?.total_sold || 0)}</strong> ventes.</div>
        <div>Le produit à plus haut revenu est <strong>${escapeHtml(highestRevenue?.name || "-")}</strong> avec <strong>${formatDT(highestRevenue?.total_revenue || 0)}</strong>.</div>
        <div>Le meilleur client est <strong>${escapeHtml(bestCustomer?.name || "-")}</strong> avec un total dépensé de <strong>${formatDT(bestCustomer?.total_spent || 0)}</strong>.</div>
        <div>La plateforme gère actuellement <strong>${kpis.total_products}</strong> produits, <strong>${kpis.total_customers}</strong> clients, et <strong>${kpis.total_orders}</strong> commandes.</div>
        <div>Le chiffre d'affaires total généré est de <strong>${formatDT(kpis.total_revenue)}</strong>.</div>
        <div>La valeur moyenne des commandes est de <strong>${formatDT(avgOrderValue)}</strong>.</div>
      `;
    }

    function buildSegmentRecommendations(segmentCounts) {
      return `
        <div class="recommendation-title">Actions recommandées</div>
        <div><strong>Dormants:</strong> relancer ces clients avec une campagne de retour, coupon ou email ciblé.</div>
        <div><strong>Faible Valeur:</strong> proposer des offres simples, bundles et campagnes de découverte produits.</div>
        <div><strong>Mid Value:</strong> pousser la fidélisation et l’upsell pour augmenter la fréquence d’achat.</div>
        <div><strong>VIP Inactive:</strong> lancer une relance premium personnalisée car leur valeur business est élevée.</div>
        <div><strong>Total des clients segmentés:</strong> ${segmentCounts.total}</div>
      `;
    }

    function renderOverviewChart(kpis) {
      const ctx = document.getElementById("overviewChart").getContext("2d");
      if (overviewChartInstance) overviewChartInstance.destroy();

      overviewChartInstance = new Chart(ctx, {
        type: "bar",
        data: {
          labels: ["Produits", "Clients", "Commandes"],
          datasets: [{
            data: [
              Number(kpis.total_products),
              Number(kpis.total_customers),
              Number(kpis.total_orders)
            ],
            backgroundColor: ["#f4c414", "#f58220", "#8d98aa"],
            borderRadius: 10,
            maxBarThickness: 80
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          layout: { padding: { top: 25, right: 20, bottom: 10, left: 20 } },
          plugins: {
            legend: { display: false },
            datalabels: {
              anchor: "end",
              align: "end",
              offset: -4,
              color: "#111827",
              font: { size: 16, weight: "bold" },
              formatter: value => value
            }
          },
          scales: {
            x: {
              ticks: { font: { size: 15, weight: "bold" } },
              grid: { display: false }
            },
            y: {
              beginAtZero: true,
              ticks: { font: { size: 14 } }
            }
          }
        }
      });
    }

    function renderTopProductsDoughnut(topProducts) {
      const ctx = document.getElementById("topProductsChart").getContext("2d");
      if (topProductsChartInstance) topProductsChartInstance.destroy();

      const colors = ["#22c55e", "#06b6d4", "#f59e0b", "#8b5cf6", "#ef4444"];
      const labels = topProducts.map(p => p.name);
      const values = topProducts.map(p => Number(p.total_sold));

      topProductsChartInstance = new Chart(ctx, {
        type: "doughnut",
        data: {
          labels,
          datasets: [{
            data: values,
            backgroundColor: colors,
            borderWidth: 3,
            borderColor: "#ffffff",
            hoverOffset: 8
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          cutout: "42%",
          layout: { padding: 20 },
          plugins: {
            legend: { display: false },
            tooltip: {
              callbacks: {
                label: function(context) {
                  return `${context.label}: ${context.raw} pcs`;
                }
              }
            },
            datalabels: {
              color: "#111827",
              font: { size: 16, weight: "bold" },
              formatter: function(value) {
                return value + " pcs";
              }
            }
          }
        }
      });

      const legendHtml = topProducts.map((item, index) => `
        <div class="legend-row">
          <div class="legend-left">
            <span class="legend-color" style="background:${colors[index]};"></span>
            <span class="legend-name rtl-text">${escapeHtml(item.name)}</span>
          </div>
          <span class="legend-value">${escapeHtml(item.total_sold)} pcs</span>
        </div>
      `).join("");

      document.getElementById("topProductsLegend").innerHTML = legendHtml || "No data";
    }

    function renderRevenueChart(revenueProducts) {
      const ctx = document.getElementById("revenueChart").getContext("2d");
      if (revenueChartInstance) revenueChartInstance.destroy();

      const top6 = revenueProducts.slice(0, 6);

      revenueChartInstance = new Chart(ctx, {
        type: "bar",
        data: {
          labels: top6.map(p => p.name),
          datasets: [{
            label: "Revenue (DT)",
            data: top6.map(p => Number(p.total_revenue)),
            backgroundColor: "#60a5fa",
            borderRadius: 10,
            maxBarThickness: 70
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          layout: { padding: { top: 25, right: 15, bottom: 15, left: 15 } },
          plugins: {
            legend: { display: false },
            datalabels: {
              anchor: "end",
              align: "top",
              color: "#111827",
              font: { size: 14, weight: "bold" },
              formatter: value => Number(value).toFixed(0) + " DT"
            },
            tooltip: {
              callbacks: {
                label: function(context) {
                  return "Revenue: " + Number(context.raw).toFixed(2) + " DT";
                }
              }
            }
          },
          scales: {
            x: {
              ticks: {
                maxRotation: 0,
                minRotation: 0,
                callback: function(value) {
                  const label = this.getLabelForValue(value);
                  return label.length > 18 ? label.substring(0, 18) + "..." : label;
                },
                font: { size: 13, weight: "bold" }
              }
            },
            y: {
              beginAtZero: true,
              ticks: { font: { size: 13 } }
            }
          }
        }
      });
    }

    function renderOrdersTable(orders) {
      const tbody = document.getElementById("ordersTableBody");
      tbody.innerHTML = "";
      const limitedOrders = orders.slice(0, 30);

      limitedOrders.forEach(order => {
        const tr = document.createElement("tr");
        tr.innerHTML = `
          <td>${escapeHtml(order.order_id)}</td>
          <td>${escapeHtml(order.customer_name)}</td>
          <td>${escapeHtml(order.product_name)}</td>
          <td>${escapeHtml(order.quantity)}</td>
          <td>${formatDT(order.unit_price)}</td>
          <td>${formatDT(order.subtotal)}</td>
        `;
        tbody.appendChild(tr);
      });
    }

    function renderSegmentsChart(segmentCounts) {
      const ctx = document.getElementById("segmentsChart").getContext("2d");
      if (segmentsChartInstance) segmentsChartInstance.destroy();

      segmentsChartInstance = new Chart(ctx, {
        type: "bar",
        data: {
          labels: ["Dormant", "Low Value", "Mid Value", "VIP Inactive"],
          datasets: [{
            label: "Customers",
            data: [
              segmentCounts.dormant,
              segmentCounts.lowValue,
              segmentCounts.midValue,
              segmentCounts.vipInactive
            ],
            backgroundColor: ["#64748b", "#f59e0b", "#8b5cf6", "#059669"],
            borderRadius: 10,
            maxBarThickness: 80
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          layout: { padding: { top: 20, right: 10, bottom: 10, left: 10 } },
          plugins: {
            legend: { display: false },
            datalabels: {
              anchor: "end",
              align: "top",
              color: "#111827",
              font: { size: 17, weight: "bold" },
              formatter: value => value
            },
            tooltip: {
              callbacks: {
                label: function(context) {
                  return `${context.label}: ${context.raw} customers`;
                }
              }
            }
          },
          scales: {
            x: {
              ticks: {
                color: "#111827",
                font: { size: 16, weight: "bold" }
              },
              grid: { display: false }
            },
            y: {
              beginAtZero: true,
              ticks: {
                color: "#111827",
                font: { size: 14, weight: "bold" }
              }
            }
          }
        }
      });
    }

    function renderSegmentsTable(segments) {
      const tbody = document.getElementById("segmentsTableBody");
      tbody.innerHTML = "";
      const limitedSegments = segments.slice(0, 20);

      limitedSegments.forEach(item => {
        const tr = document.createElement("tr");
        tr.innerHTML = `
          <td>${escapeHtml(item.customer_name)}</td>
          <td>${escapeHtml(item.segment_label)}</td>
          <td>${escapeHtml(item.recency)}</td>
          <td>${escapeHtml(item.frequency)}</td>
          <td>${formatDT(item.monetary)}</td>
        `;
        tbody.appendChild(tr);
      });
    }

    function countSegments(segments) {
      const counts = {
        dormant: 0,
        lowValue: 0,
        midValue: 0,
        vipInactive: 0,
        total: segments.length
      };

      segments.forEach(item => {
        const label = String(item.segment_label || "").trim();
        if (label === "Dormant") counts.dormant++;
        else if (label === "Low Value") counts.lowValue++;
        else if (label === "Mid Value") counts.midValue++;
        else if (label === "VIP Inactive") counts.vipInactive++;
      });

      return counts;
    }

    function renderCohortChart(cohorts) {
      const ctx = document.getElementById("cohortChart").getContext("2d");
      if (cohortChartInstance) cohortChartInstance.destroy();

      const cohortZero = cohorts
        .filter(item => String(item.cohort_index) === "0")
        .sort((a, b) => a.cohort_month.localeCompare(b.cohort_month))
        .slice(-12);

      const labels = cohortZero.map(item => item.cohort_month);
      const values = cohortZero.map(item => Number(item.customer_count));

      cohortChartInstance = new Chart(ctx, {
        type: "bar",
        data: {
          labels: labels,
          datasets: [{
            label: "New Customers",
            data: values,
            backgroundColor: "#60a5fa",
            borderRadius: 8,
            maxBarThickness: 38
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              display: false
            },
            datalabels: {
              display: false
            },
            tooltip: {
              callbacks: {
                label: function(context) {
                  return `${context.label}: ${context.raw} customers`;
                }
              }
            }
          },
          scales: {
            x: {
              ticks: {
                color: "#111827",
                font: {
                  size: 12,
                  weight: "bold"
                }
              },
              grid: {
                display: false
              }
            },
            y: {
              beginAtZero: true,
              ticks: {
                color: "#111827",
                font: {
                  size: 12
                }
              }
            }
          }
        }
      });
    }

    function renderCohortTable(cohorts) {
      const tbody = document.getElementById("cohortTableBody");
      tbody.innerHTML = "";

      const limited = cohorts.slice(-20);

      limited.forEach(item => {
        const tr = document.createElement("tr");
        tr.innerHTML = `
          <td>${escapeHtml(item.cohort_month)}</td>
          <td>${escapeHtml(item.cohort_index)}</td>
          <td>${escapeHtml(item.customer_count)}</td>
        `;
        tbody.appendChild(tr);
      });
    }

    function parseRecommendationItems(rawText) {
      if (!rawText) return [];
      return rawText
        .split(/\s*;\s*/)
        .map(item => item.trim())
        .filter(Boolean);
    }

    function parseTopProduct(rawText) {
      const match = rawText.match(/^(.*)\s*\(([^)]+)\)\s*-\s*([0-9.,]+)\s*€$/);
      if (match) {
        return {
          name: match[1].trim(),
          reference: match[2].trim(),
          price: `${match[3].trim()} €`
        };
      }
      return {
        name: rawText,
        reference: "-",
        price: "-"
      };
    }

    function renderRecommendations(recommendations) {
      document.getElementById("statBestDay").textContent = recommendations.best_day || "-";
      document.getElementById("statBestHour").textContent = recommendations.best_hour !== undefined
        ? `${String(recommendations.best_hour).padStart(2, '0')}:00`
        : "-";
      document.getElementById("statBestCombo").textContent = recommendations.best_day_hour || "-";
      document.getElementById("mlBestDay").textContent = recommendations.ml_predicted_best_day || "-";
      document.getElementById("mlBestHour").textContent = recommendations.ml_predicted_best_hour !== undefined
        ? `${String(recommendations.ml_predicted_best_hour).padStart(2, '0')}:00`
        : "-";
      document.getElementById("mlPredictedRevenue").textContent = recommendations.ml_predicted_revenue !== undefined
        ? formatDT(recommendations.ml_predicted_revenue)
        : "-";

      const productsContainer = document.getElementById("recoTopProductsItems");
      const actionsContainer = document.getElementById("recoProductsActions");
      const actionsSection = document.getElementById("recoProductsNoteList");

      productsContainer.innerHTML = "";
      actionsContainer.innerHTML = "";
      actionsSection.style.display = "";

      if (Array.isArray(recommendations.products) && recommendations.products.length > 0) {
        recommendations.products.forEach(product => {
          const card = document.createElement("div");
          card.className = "recommendation-card";
          card.innerHTML = `
            <div class="recommendation-card-title">${escapeHtml(product.name)}</div>
            <div class="recommendation-card-meta">
              <div>Réf: <strong>${escapeHtml(product.reference || "-")}</strong></div>
              <div>Revenu: <strong>${escapeHtml(formatDT(product.revenue || 0))}</strong></div>
            </div>
            <div class="recommendation-card-meta">
              <div>Quantité: <strong>${escapeHtml(String(product.quantity || "-"))}</strong></div>
              <div>Commandes: <strong>${escapeHtml(String(product.order_count || "-"))}</strong></div>
            </div>
            <div class="recommendation-card-footer">
              <span class="recommendation-badge">${escapeHtml(product.trend || "-")}</span>
              <span class="recommendation-reason">${escapeHtml(product.reason || "-")}</span>
            </div>
          `;
          productsContainer.appendChild(card);
        });
        actionsSection.style.display = "none";
      } else {
        const productItems = parseRecommendationItems(recommendations.top_products);
        const actionItems = parseRecommendationItems(recommendations.product_recommendations);

        if (productItems.length === 0) {
          productsContainer.innerHTML = `<div class="recommendation-empty">Aucune recommandation produit disponible.</div>`;
        } else {
          productItems.forEach(item => {
            const product = parseTopProduct(item);
            const card = document.createElement("div");
            card.className = "recommendation-card";
            card.innerHTML = `
              <div class="recommendation-card-title">${escapeHtml(product.name)}</div>
              <div class="recommendation-card-meta">
                <div>Réf: <strong>${escapeHtml(product.reference)}</strong></div>
                <div>Prix: <strong>${escapeHtml(product.price)}</strong></div>
              </div>
            `;
            productsContainer.appendChild(card);
          });
        }

        if (actionItems.length === 0) {
          actionsContainer.innerHTML = `<li class="recommendation-empty">Aucune action recommandée disponible.</li>`;
        } else {
          actionItems.forEach(item => {
            const li = document.createElement("li");
            li.textContent = item;
            actionsContainer.appendChild(li);
          });
        }
      }
    }

    async function loadDashboard() {
      try {
        const [
          kpis,
          orders,
          topProducts,
          revenueProducts,
          bestCustomer,
          customerSegments,
        customerCohorts,
        campaignRecommendations
      ] = await Promise.all([
        fetchJson(`${apiBase}/get_kpis.php`),
        fetchJson(`${apiBase}/get_orders.php`),
        fetchJson(`${apiBase}/get_top_products.php`),
        fetchJson(`${apiBase}/get_revenue_products.php`),
        fetchJson(`${apiBase}/get_best_customer.php`),
        fetchJson(`${apiBase}/get_customer_segments.php`),
        fetchJson(`${apiBase}/get_customer_cohorts.php`),
        fetchJson(`${apiBase}/get_campaign_recommendations.php`)
      ]);

      document.getElementById("totalProducts").textContent = kpis.total_products;
        document.getElementById("totalCustomers").textContent = kpis.total_customers;
        document.getElementById("totalOrders").textContent = kpis.total_orders;
        document.getElementById("totalRevenue").textContent = formatDT(kpis.total_revenue);
        document.getElementById("revenueHighlight").textContent = formatDT(kpis.total_revenue);

        document.getElementById("summaryProducts").textContent = kpis.total_products;
        document.getElementById("summaryCustomers").textContent = kpis.total_customers;
        document.getElementById("summaryOrders").textContent = kpis.total_orders;
        document.getElementById("summaryRevenue").textContent = formatDT(kpis.total_revenue);

        const topProduct = topProducts?.[0];
        const topRevenueProduct = revenueProducts?.[0];

        document.getElementById("topProductLabel").innerHTML =
          `produit le plus vendu: <span class="rtl-text">${escapeHtml(topProduct?.name || "-")}</span>`;
        document.getElementById("topProductSold").textContent =
          `Vendu: ${topProduct?.total_sold || 0}`;

        document.getElementById("topRevenueProductLabel").innerHTML =
          `Produit à Plus Haut Revenu: <span class="rtl-text">${escapeHtml(topRevenueProduct?.name || "-")}</span>`;
        document.getElementById("topRevenueProductValue").textContent =
          `revenu: ${formatDT(topRevenueProduct?.total_revenue || 0)}`;

        document.getElementById("bestCustomerLabel").textContent =
          `Meilleur Client: ${bestCustomer?.name || "-"}`;
        document.getElementById("bestCustomerSpent").textContent =
          `Dépensé: ${formatDT(bestCustomer?.total_spent || 0)}`;

        document.getElementById("insightsBox").innerHTML =
          buildInsights(kpis, topProducts, revenueProducts, bestCustomer);

        const segmentCounts = countSegments(customerSegments);

        document.getElementById("dormantCount").textContent = segmentCounts.dormant;
        document.getElementById("lowValueCount").textContent = segmentCounts.lowValue;
        document.getElementById("midValueCount").textContent = segmentCounts.midValue;
        document.getElementById("vipInactiveCount").textContent = segmentCounts.vipInactive;

        document.getElementById("segmentRecommendations").innerHTML =
          buildSegmentRecommendations(segmentCounts);

        renderOverviewChart(kpis);
        renderTopProductsDoughnut(topProducts);
        renderRevenueChart(revenueProducts);
        renderOrdersTable(orders);
        renderSegmentsChart(segmentCounts);
        renderSegmentsTable(customerSegments);
        renderCohortChart(customerCohorts);
        renderCohortTable(customerCohorts);
        renderRecommendations(campaignRecommendations);

      } catch (error) {
        console.error(error);
        document.getElementById("insightsBox").innerHTML =
          `<span style="color:#b91c1c;">Erreur: Impossible de charger les données du tableau de bord.</span>`;
      }
    }

    loadDashboard();

    // Section Navigation Functionality
    function scrollToSection(sectionId) {
      const element = document.getElementById(sectionId);
      if (element) {
        const navHeight = document.querySelector('.section-nav').offsetHeight + 90;
        const elementPosition = element.getBoundingClientRect().top + window.scrollY;
        window.scrollTo({
          top: elementPosition - navHeight,
          behavior: 'smooth'
        });
        updateActiveButton(sectionId);
      }
    }

    function updateActiveButton(sectionId) {
      const buttons = document.querySelectorAll('.section-nav-btn');
      buttons.forEach(btn => btn.classList.remove('active'));
      
      const mapping = {
        'analytics': 0,
        'summary': 1,
        'highlights': 2,
        'recommendations': 3,
        'segmentation': 4,
        'cohorts': 5,
        'products': 6,
        'revenue': 7,
        'orders': 8
      };
      
      const buttonIndex = mapping[sectionId];
      if (buttonIndex !== undefined) {
        buttons[buttonIndex].classList.add('active');
      }
    }

    // Update active button on scroll
    window.addEventListener('scroll', () => {
      const sections = ['analytics', 'summary', 'highlights', 'recommendations', 'segmentation', 'cohorts', 'products', 'revenue', 'orders'];
      let currentSection = 'analytics';
      const navHeight = document.querySelector('.section-nav').offsetHeight + 90;

      sections.forEach(sectionId => {
        const element = document.getElementById(sectionId);
        if (element) {
          const elementPosition = element.getBoundingClientRect().top;
          if (elementPosition <= navHeight + 100) {
            currentSection = sectionId;
          }
        }
      });

      updateActiveButton(currentSection);
    });
  </script>
</body>
</html>