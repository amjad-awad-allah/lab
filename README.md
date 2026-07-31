# Cube Laboratory Measurement & CV % Analytics Application

A high-performance, local Laravel 12 web application designed for recording, analyzing, visualizing, and exporting laboratory measurement tests for **Cube** devices.

---

## 📌 Project Overview

This application provides laboratory technicians and researchers with a seamless tool to record dual-channel signal measurements (**Measurement C** and **Measurement T**) for lateral flow assay devices or optical readers. It automatically evaluates the **T/C ratio**, computes sample statistical metrics (**CV %**, **SD**, **Mean**, **SE**, **Median**, **Min/Max**, **Variance**), visualizes trends via dual-line Chart.js graphs, and exports formatted reports to **Excel (with embedded photo thumbnails)**, **PDF**, and **CSV**.

---

## 🛠️ Technology Stack

- **Framework:** Laravel 12.x
- **Language:** PHP 8.4 / 8.2
- **Database:** SQLite
- **Frontend Architecture:** Blade Templates + Bootstrap 5.3 + Bootstrap Icons
- **Data Visualization:** Chart.js 4.x
- **Testing:** PHPUnit / Pest (10 Automated Tests, 43 Assertions)
- **Usage Model:** Single-user local deployment (No authentication required)

---

## ✨ Key Features

### 1. Cube Device Management
- **Unique Serial Numbers:** Required unique identifier per device.
- **Custom Color Swatches:** Assign custom hex color tags to each Cube device for visual identification.
- **Lot Number:** Optional tracking lot number.
- **Device Dashboard:** Summary cards showing total test groups, measurements, and registration dates.

### 2. Flexible Test Groups
- **Dynamic Test Creation:** Specify custom group names (e.g., *Positive*, *Negative*, *Calibration*) and target test counts ($N$).
- **Unit Configuration:** Custom unit definitions (e.g., `mg/ml`, `nm`, `%`, `RFU`).
- **Auto-Generated Rows:** Automatically generates $N$ editable test measurement slots upon group creation.

### 3. Dual-Channel Measurements & T/C Ratio
- **Measurement C:** Baseline reference signal input (Control Line).
- **Measurement T:** Target analyte signal input (Test Line).
- **T / C Ratio:** Automatic calculation of normalized ratio $\text{Ratio}_i = \frac{T_i}{C_i}$.
- **Photo Gallery Lightbox:** Upload and attach multiple high-resolution laboratory photo attachments per test slot with instant modal preview.

### 4. Precision Statistics & CV % Quality Badges
Real-time evaluation across 3 analysis channels (**T/C Ratio**, **Line C**, **Line T**):
- **Coefficient of Variation (CV %):** Highlighted as the primary Key Performance Indicator (KPI).
- **CV % Quality Badges:**
  - 🟢 **CV ≤ 5.0%:** *Excellent Precision*
  - 🟡 **5.0% < CV ≤ 10.0%:** *Acceptable Precision*
  - 🔴 **CV > 10.0%:** *High Variability*
- **Full Statistical Suite:** Count ($N$), Mean ($\bar{x}$), Median, Sample Standard Deviation ($SD$), Standard Error ($SE$), Minimum, Maximum, and Sample Variance ($S^2$).

### 5. Interactive Dual-Line Trend Chart
- Responsive Chart.js graph displaying Line C vs. Line T signal trends across test numbers.
- Hover tooltips displaying exact signal values, measurement units, and normalized T/C ratio calculations.

### 6. Multi-Cube Side-by-Side Comparison
- Compare measurement summaries and CV % precision metrics across multiple selected Cube devices simultaneously.

### 7. Export Suite
- **Excel with Embedded Photos (`.xls`):** Generates styled HTML spreadsheets with base64 embedded image thumbnails ($60 \times 60\text{px}$), color background swatches, 2-decimal formatting, and focused CV % summary tables.
- **Printable PDF Reports:** Formatted laboratory printable reports integrated with browser print/Save as PDF.
- **CSV Data Export:** UTF-8 BOM CSV spreadsheet output with raw test entries and CV % summary breakdown.

---

## 🧮 Statistical Formulas Reference

| Metric | Formula | Description |
| :--- | :--- | :--- |
| **Measurement Count ($N$)** | $N = \text{count}(x_1, \dots, x_N)$ | Total valid data points |
| **Mean ($\bar{x}$)** | $\bar{x} = \frac{\sum_{i=1}^{N} x_i}{N}$ | Arithmetic average |
| **Sample Variance ($S^2$)** | $S^2 = \frac{\sum_{i=1}^{N} (x_i - \bar{x})^2}{N - 1}$ | Sample variance ($N-1$ degrees of freedom) |
| **Standard Deviation ($SD$)** | $SD = \sqrt{S^2}$ | Sample standard deviation |
| **Standard Error ($SE$)** | $SE = \frac{SD}{\sqrt{N}}$ | Standard error of the mean |
| **Coefficient of Variation ($CV\%$)** | $CV\% = \left(\frac{SD}{\bar{x}}\right) \times 100\%$ | Relative variation percentage |
| **T / C Ratio** | $\text{Ratio}_i = \frac{T_i}{C_i}$ | Normalized Test to Control ratio |

---

## 🚀 Installation & Local Setup Guide

### Prerequisites
- **PHP:** 8.2 or higher (with `pdo_sqlite` and `mbstring` extensions enabled)
- **Composer:** 2.x
- **Git**

### Step-by-Step Installation

1. **Clone the Repository:**
   ```bash
   git clone https://github.com/amjad-awad-allah/lab.git
   cd lab
   ```

2. **Install PHP Dependencies:**
   ```bash
   composer install
   ```

3. **Configure Environment File:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Initialize SQLite Database:**
   ```bash
   touch database/database.sqlite
   php artisan migrate --seed
   ```

5. **Link Public Storage (For Image Uploads):**
   ```bash
   php artisan storage:link
   ```

6. **Start Local Development Server:**
   ```bash
   php artisan serve --port=8001
   ```

7. **Access the Application:**
   Open your browser and navigate to:
   `http://127.0.0.1:8001`

---

## 🧪 Running Automated Tests

Run the test suite to verify unit calculations and feature workflows:

```bash
php artisan test
```

Expected output:
```text
  PASS  Tests\Unit\ExampleTest
  PASS  Tests\Unit\StatisticsServiceTest
  PASS  Tests\Feature\CubeMeasurementTest
  PASS  Tests\Feature\ExampleTest

  Tests:    10 passed (43 assertions)
```

## 📬 Contact & Connect
- **LinkedIn**: [amjad-awad-allah](https://www.linkedin.com/in/amjad-awad-allah)
- **Email**: [amjad.awadallah93@gmail.com](mailto:amjad.awadallah93@gmail.com)
- **GitHub**: [@amjad-awad-allah](https://github.com/amjad-awad-allah)

## 📄 License

This application is created for local laboratory usage under the **MIT License**.
