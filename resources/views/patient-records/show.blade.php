<x-layout>
    <div class="container mt-4">
        <div class="dashboard-grid">
            <!-- LEFT COLUMN: Medical Device Interface (Data from Database) -->
            <div class="device-interface">
                <div class="device-header">
                    <div class="device-title">
                        <i class="fas fa-microscope"></i>
                        <span>MediScan DX-3000</span>
                    </div>
                    <div class="device-badge">
                        <i class="fas fa-database"></i>
                        <span>Data Source: EHR Database</span>
                    </div>
                </div>

                <div class="device-body">
                    <!-- Main Display Screen -->
                    <div class="main-display">
                        <div class="display-header">
                            <i class="fas fa-heartbeat"></i>
                            <span>{{$record->patient?->first_name}} /PATIENT VITALS PANEL</span>
                            <i class="fas fa-check-circle" style="color: #10b981;"></i>
                        </div>

                        <!-- 6 Core Vitals Grid -->
                        <div class="vitals-container">
                            <!-- Temperature -->
                            <div class="vital-card temperature">
                                <div class="vital-icon">
                                    <i class="fas fa-thermometer-half"></i>
                                </div>
                                <div class="vital-details">
                                    <div class="vital-label">Temperature</div>
                                    <div class="vital-value">
                                        {{ $record->temperature ?? '36.6' }}
                                        <span class="vital-unit">°C</span>
                                    </div>
                                    <div class="vital-status">
                                        @php
                                            $temp = floatval(str_replace('°C', '', $record->temperature ?? '36.6'));
                                        @endphp
                                        @if($temp > 37.5)
                                            <span class="status-warning"><i class="fas fa-arrow-up"></i> Elevated</span>
                                        @elseif($temp < 36.0)
                                            <span class="status-info"><i class="fas fa-arrow-down"></i> Low</span>
                                        @else
                                            <span class="status-normal"><i class="fas fa-check"></i> Normal</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Blood Pressure -->
                            <div class="vital-card pressure">
                                <div class="vital-icon">
                                    <i class="fas fa-tachometer-alt"></i>
                                </div>
                                <div class="vital-details">
                                    <div class="vital-label">Blood Pressure</div>
                                    <div class="vital-value">
                                        {{ $record->blood_pressure ?? '118/76' }}
                                        <span class="vital-unit">mmHg</span>
                                    </div>
                                    <div class="vital-status">
                                        @php
                                            $bp = $record->blood_pressure ?? '118/76';
                                            preg_match('/(\d+)\/(\d+)/', $bp, $bpParts);
                                            $sys = $bpParts[1] ?? 118;
                                            $dia = $bpParts[2] ?? 76;
                                        @endphp
                                        @if($sys > 130 || $dia > 80)
                                            <span class="status-warning"><i class="fas fa-exclamation-triangle"></i> High-Normal</span>
                                        @elseif($sys < 90 || $dia < 60)
                                            <span class="status-info"><i class="fas fa-arrow-down"></i> Low</span>
                                        @else
                                            <span class="status-normal"><i class="fas fa-heart"></i> Optimal</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Pulse -->
                            <div class="vital-card pulse">
                                <div class="vital-icon">
                                    <i class="fas fa-heart"></i>
                                </div>
                                <div class="vital-details">
                                    <div class="vital-label">Heart Rate</div>
                                    <div class="vital-value">
                                        {{ $record->pulse ?? '72' }}
                                        <span class="vital-unit">bpm</span>
                                    </div>
                                    <div class="vital-status">
                                        @php
                                            $pulse = intval($record->pulse ?? 72);
                                        @endphp
                                        @if($pulse > 100)
                                            <span class="status-warning"><i class="fas fa-chart-line"></i> Tachycardia</span>
                                        @elseif($pulse < 60)
                                            <span class="status-info"><i class="fas fa-chart-line"></i> Bradycardia</span>
                                        @else
                                            <span class="status-normal"><i class="fas fa-waveform"></i> Normal Rhythm</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Respiratory Rate -->
                            <div class="vital-card respiration">
                                <div class="vital-icon">
                                    <i class="fas fa-lungs"></i>
                                </div>
                                <div class="vital-details">
                                    <div class="vital-label">Respiratory Rate</div>
                                    <div class="vital-value">
                                        {{ $record->respiratory_rate ?? '16' }}
                                        <span class="vital-unit">breaths/min</span>
                                    </div>
                                    <div class="vital-status">
                                        @php
                                            $resp = intval($record->respiratory_rate ?? 16);
                                        @endphp
                                        @if($resp > 20)
                                            <span class="status-warning"><i class="fas fa-arrow-up"></i> Tachypnea</span>
                                        @elseif($resp < 12)
                                            <span class="status-info"><i class="fas fa-arrow-down"></i> Bradypnea</span>
                                        @else
                                            <span class="status-normal"><i class="fas fa-check"></i> Normal</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Oxygen Saturation -->
                            <div class="vital-card oxygen">
                                <div class="vital-icon">
                                    <i class="fas fa-wind"></i>
                                </div>
                                <div class="vital-details">
                                    <div class="vital-label">Oxygen Saturation</div>
                                    <div class="vital-value">
                                        {{ $record->oxygen_saturation ?? '98' }}
                                        <span class="vital-unit">% SpO₂</span>
                                    </div>
                                    <div class="vital-status">
                                        @php
                                            $oxy = intval($record->oxygen_saturation ?? 98);
                                        @endphp
                                        @if($oxy < 92)
                                            <span class="status-critical"><i class="fas fa-exclamation-circle"></i> Critical</span>
                                        @elseif($oxy < 95)
                                            <span class="status-warning"><i class="fas fa-chart-line"></i> Borderline</span>
                                        @else
                                            <span class="status-normal"><i class="fas fa-check-circle"></i> Excellent</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- ECG Interpretation (Generated from other vitals) -->
                            <div class="vital-card ecg">
                                <div class="vital-icon">
                                    <i class="fas fa-activity"></i>
                                </div>
                                <div class="vital-details">
                                    <div class="vital-label">ECG Analysis</div>
                                    <div class="vital-value">
                                        @php
                                            $heartRate = intval($record->pulse ?? 72);
                                            if($heartRate >= 60 && $heartRate <= 100) {
                                                echo "Normal Sinus";
                                            } elseif($heartRate > 100) {
                                                echo "Tachycardia";
                                            } else {
                                                echo "Bradycardia";
                                            }
                                        @endphp
                                    </div>
                                    <div class="vital-status">
                                        @php
                                            $hr = intval($record->pulse ?? 72);
                                            $oxyVal = intval($record->oxygen_saturation ?? 98);
                                            if($hr >= 60 && $hr <= 100 && $oxyVal >= 95) {
                                                echo '<span class="status-normal"><i class="fas fa-heartbeat"></i> Regular Rhythm</span>';
                                            } elseif($hr > 100) {
                                                echo '<span class="status-warning"><i class="fas fa-bolt"></i> High Rate</span>';
                                            } else {
                                                echo '<span class="status-info"><i class="fas fa-clock"></i> Monitor</span>';
                                            }
                                        @endphp
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Additional Health Metrics -->
                        <div class="metrics-panel">
                            <div class="metric-item">
                                <i class="fas fa-thermometer"></i>
                                <div class="metric-info">
                                    <span>Body Temperature Trend</span>
                                    @php
                                        $tempVal = floatval(str_replace('°C', '', $record->temperature ?? '36.6'));
                                        $trendIcon = $tempVal > 37.0 ? 'fa-arrow-up' : ($tempVal < 36.2 ? 'fa-arrow-down' : 'fa-minus');
                                        $trendColor = $tempVal > 37.0 ? '#e74c3c' : ($tempVal < 36.2 ? '#3498db' : '#27ae60');
                                    @endphp
                                    <strong style="color: {{ $trendColor }};"><i class="fas {{ $trendIcon }}"></i> {{ $tempVal > 37.0 ? 'Above Baseline' : ($tempVal < 36.2 ? 'Below Baseline' : 'Stable') }}</strong>
                                </div>
                            </div>
                            <div class="metric-item">
                                <i class="fas fa-chart-line"></i>
                                <div class="metric-info">
                                    <span>Cardiac Risk Index</span>
                                    @php
                                        $sysBP = $bpParts[1] ?? 118;
                                        $riskScore = ($sysBP > 130 ? 2 : ($sysBP > 120 ? 1 : 0)) + ($pulse > 90 ? 1 : 0);
                                        $riskText = $riskScore >= 2 ? 'Moderate' : ($riskScore >= 1 ? 'Low' : 'Minimal');
                                        $riskClass = $riskScore >= 2 ? '#e67e22' : ($riskScore >= 1 ? '#f39c12' : '#27ae60');
                                    @endphp
                                    <strong style="color: {{ $riskClass }};">{{ $riskText }} Risk</strong>
                                </div>
                            </div>
                            <div class="metric-item">
                                <i class="fas fa-lungs"></i>
                                <div class="metric-info">
                                    <span>Oxygen Delivery Index</span>
                                    @php
                                        $oxyEff = $oxyVal >= 95 ? 'Optimal' : ($oxyVal >= 90 ? 'Reduced' : 'Severe Reduction');
                                        $oxyColor = $oxyVal >= 95 ? '#27ae60' : ($oxyVal >= 90 ? '#e67e22' : '#e74c3c');
                                    @endphp
                                    <strong style="color: {{ $oxyColor }};">{{ $oxyEff }}</strong>
                                </div>
                            </div>
                        </div>

                        <!-- AI Summary Card -->
                        <div class="ai-summary">
                            <i class="fas fa-robot"></i>
                            <div class="summary-text">
                                <strong>Clinical Insights</strong>
                                <p>
                                    @php
                                        $symptoms = $record->symptoms ?? 'No symptoms reported';
                                        $notes = $record->notes ?? '';
                                        if(strlen($symptoms) > 50) $symptoms = substr($symptoms, 0, 50) . '...';
                                        echo "Patient presents with: {$symptoms}. ";
                                        if($temp > 37.5) echo "Mild fever detected. ";
                                        if($pulse > 90) echo "Elevated heart rate observed. ";
                                        if($oxyVal < 95) echo "Oxygen saturation requires monitoring. ";
                                        echo "Based on database records, vitals are " . ($temp <= 37.5 && $pulse <= 100 && $oxyVal >= 95 ? "within normal parameters." : "outside optimal range. Follow-up recommended.");
                                    @endphp
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="device-footer">
                    <i class="fas fa-database"></i> Data retrieved from Electronic Health Record (EHR) • Last updated: {{ now()->format('d M Y, H:i') }}
                </div>
            </div>

            <!-- RIGHT COLUMN: Original Record Details (Preserved Exactly) -->
            <div class="card shadow-sm border-0 record-card">
                <div class="card-body">
                    <div class="record-title">
                        <i class="fas fa-notes-medical"></i>
                        <h4>📋 Record Details</h4>
                    </div>
                    <hr>
                    <div class="record-fields">
                        <div class="field-item">
                            <span class="field-icon">🌡</span>
                            <span class="field-label">Temperature:</span>
                            <span class="field-value">{{ $record->temperature ?? 'Not recorded' }}</span>
                        </div>
                        <div class="field-item">
                            <span class="field-icon">❤️</span>
                            <span class="field-label">Blood Pressure:</span>
                            <span class="field-value">{{ $record->blood_pressure ?? 'Not recorded' }}</span>
                        </div>
                        <div class="field-item">
                            <span class="field-icon">💓</span>
                            <span class="field-label">Pulse:</span>
                            <span class="field-value">{{ $record->pulse ?? 'Not recorded' }}</span>
                        </div>
                        <div class="field-item">
                            <span class="field-icon">🌬</span>
                            <span class="field-label">Respiratory:</span>
                            <span class="field-value">{{ $record->respiratory_rate ?? 'Not recorded' }}</span>
                        </div>
                        <div class="field-item">
                            <span class="field-icon">🫁</span>
                            <span class="field-label">Oxygen:</span>
                            <span class="field-value">{{ $record->oxygen_saturation ?? 'Not recorded' }}</span>
                        </div>
                        <div class="field-item full-width">
                            <span class="field-icon">🤒</span>
                            <span class="field-label">Symptoms:</span>
                            <span class="field-value">{{ $record->symptoms ?? 'None reported' }}</span>
                        </div>
                        <div class="field-item full-width">
                            <span class="field-icon">📝</span>
                            <span class="field-label">Notes:</span>
                            <span class="field-value">{{ $record->notes ?? 'No additional notes' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Modern Admin Dashboard Styles */
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 0.9fr;
            gap: 1.8rem;
            align-items: start;
        }

        /* Left Column - Device Interface */
        .device-interface {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 20px 35px -10px rgba(0, 0, 0, 0.2);
            transition: transform 0.2s;
        }

        .device-header {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            padding: 1rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .device-title {
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
            font-weight: 600;
            font-size: 1.1rem;
        }

        .device-title i {
            font-size: 1.4rem;
            color: #60a5fa;
        }

        .device-badge {
            background: rgba(16, 185, 129, 0.15);
            padding: 0.3rem 0.9rem;
            border-radius: 20px;
            font-size: 0.7rem;
            color: #86efac;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .device-body {
            padding: 1.5rem;
        }

        .main-display {
            background: #0f172a;
            border-radius: 20px;
            padding: 1.2rem;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .display-header {
            background: #1e293b;
            padding: 0.6rem 1rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #cbd5e1;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 1px;
        }

        .vitals-container {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .vital-card {
            background: #1e293b;
            border-radius: 16px;
            padding: 1rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: all 0.2s;
            border-left: 3px solid;
        }

        .vital-card.temperature { border-left-color: #ef4444; }
        .vital-card.pressure { border-left-color: #3b82f6; }
        .vital-card.pulse { border-left-color: #ec489a; }
        .vital-card.respiration { border-left-color: #10b981; }
        .vital-card.oxygen { border-left-color: #06b6d4; }
        .vital-card.ecg { border-left-color: #f59e0b; }

        .vital-icon {
            width: 48px;
            height: 48px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: #94a3b8;
        }

        .vital-details {
            flex: 1;
        }

        .vital-label {
            font-size: 0.65rem;
            text-transform: uppercase;
            color: #94a3b8;
            letter-spacing: 0.5px;
            display: block;
        }

        .vital-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: #f1f5f9;
            line-height: 1.2;
        }

        .vital-unit {
            font-size: 0.7rem;
            color: #64748b;
            margin-left: 4px;
        }

        .vital-status {
            font-size: 0.65rem;
            margin-top: 4px;
        }

        .status-normal { color: #10b981; }
        .status-warning { color: #f59e0b; }
        .status-critical { color: #ef4444; }
        .status-info { color: #3b82f6; }

        .metrics-panel {
            background: #1e293b;
            border-radius: 16px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 0.8rem;
        }

        .metric-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0.5rem;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 12px;
        }

        .metric-item i {
            font-size: 1.2rem;
            color: #60a5fa;
            width: 30px;
        }

        .metric-info {
            flex: 1;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .metric-info span {
            font-size: 0.75rem;
            color: #cbd5e1;
        }

        .metric-info strong {
            font-size: 0.8rem;
        }

        .ai-summary {
            background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
            border-radius: 16px;
            padding: 1rem;
            display: flex;
            gap: 12px;
            align-items: flex-start;
        }

        .ai-summary i {
            font-size: 1.5rem;
            color: #93c5fd;
        }

        .summary-text strong {
            display: block;
            font-size: 0.75rem;
            color: #bfdbfe;
            margin-bottom: 4px;
        }

        .summary-text p {
            font-size: 0.7rem;
            color: #e0e7ff;
            line-height: 1.4;
            margin: 0;
        }

        .device-footer {
            background: rgba(0, 0, 0, 0.3);
            padding: 0.8rem;
            text-align: center;
            font-size: 0.65rem;
            color: #64748b;
            display: flex;
            justify-content: center;
            gap: 8px;
            align-items: center;
        }

        /* Right Column - Original Record Card */
        .record-card {
            border-radius: 24px !important;
            background: white;
        }

        .record-title {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .record-title h4 {
            margin: 0;
            font-weight: 600;
            color: #1e293b;
        }

        .record-fields {
            display: flex;
            flex-direction: column;
            gap: 0.8rem;
        }

        .field-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0.6rem;
            background: #f8fafc;
            border-radius: 12px;
        }

        .field-icon {
            font-size: 1.2rem;
            width: 32px;
        }

        .field-label {
            font-weight: 600;
            color: #475569;
            min-width: 110px;
        }

        .field-value {
            color: #0f172a;
            flex: 1;
        }

        .full-width {
            grid-column: span 2;
        }

        hr {
            margin: 1rem 0;
            border-color: #e2e8f0;
        }

        @media (max-width: 1000px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
            .vitals-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</x-layout>
