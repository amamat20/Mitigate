

from typing import Dict, Any

# bobot tiap parameter (total ~1.0)
WEIGHTS = {
    "site_class": 0.15,
    "material_structure": 0.12,
    "concrete_grade": 0.08,
    "steel_grade": 0.06,
    "num_floors": 0.08,
    "plan_symmetry": 0.07,
    "has_shear_wall": 0.10,
    "has_bracing": 0.06,
    "foundation_type": 0.06,
    "joint_quality": 0.12,
    "roof_weight": 0.04,
    "expected_design": 0.06,
    "drift_ratio": 0.10  # dipake hanya jika ada
}

# mapping skor per opsi (range -1 .. +1)
SCORES = {
    "site_class": {"A": 1.0, "B": 0.6, "C": 0.0, "D": -0.6, "E": -1.0},
    "material_structure": {"baja": 0.9, "beton": 0.5, "kayu": 0.3, "batu_bata_ringan": -0.8},
    "concrete_grade": {"<=20": -0.4, "25": 0.2, ">=30": 0.6},
    "steel_grade": {"<=300": -0.2, "420": 0.6},
    "num_floors": { "1": 0.5, "2": 0.2, "3": -0.1, ">=4": -0.5 },
    "plan_symmetry": {"simetris": 0.4, "asimetris": -0.4},
    "has_shear_wall": {"ya": 0.8, "tidak": -0.2},
    "has_bracing": {"ya": 0.5, "tidak": -0.2},
    "foundation_type": {"pondasi_tapak": -0.2, "pondasi_cakar": 0.1, "pondasi_tiang": 0.6, "pondasi_plat": 0.3},
    "joint_quality": {"baik": 1.0, "sedang": 0.0, "buruk": -1.0},
    "roof_weight": {"ringan": 0.4, "sedang": 0.0, "berat": -0.4},
    "expected_design": {"ya": 0.6, "tidak": -0.6}
}

# aturan tambahan (penalty/bonus) - list of functions applying modifications
def apply_rule_adjustments(inputs: Dict[str, Any]) -> float:
    """Return a CF adjustment (can be negative) based on custom rules."""
    adj = 0.0
    # Rule examples
    if inputs.get("site_class") == "E":
        adj -= 0.25
    if inputs.get("joint_quality") == "buruk":
        adj -= 0.3
    if inputs.get("has_shear_wall") == "ya":
        adj += 0.20
    if inputs.get("material_structure") == "batu_bata_ringan":
        adj -= 0.35
    if inputs.get("expected_design") == "ya":
        adj += 0.15
    # High-rise penalty
    nf = inputs.get("num_floors")
    try:
        if isinstance(nf, str) and nf.startswith(">="):
            nf_val = int(nf.replace(">=", ""))
        else:
            nf_val = int(nf)
        if nf_val >= 4:
            adj -= 0.2
    except:
        pass
    # direct drift penalty (if provided)
    drift = inputs.get("drift_ratio")
    if drift is not None:
        try:
            d = float(drift)
            # diinterpretasikan dalam persen (misal 0.5 berarti 0.5%)
            if d > 0.5:
                adj -= 0.5
            elif d > 0.3:
                adj -= 0.3
            elif d > 0.1:
                adj -= 0.1
        except:
            pass
    return adj

def compute_score(inputs: Dict[str, Any]) -> float:
    """Compute weighted normalized score in [-1, +1]."""
    total = 0.0
    total_weight = 0.0
    for key, w in WEIGHTS.items():
        total_weight += w
        if key == "drift_ratio":
            # handled as rule adjustment, or optionally as direct scoring if numeric
            continue
        val = inputs.get(key)
        if val is None:
            # skip if not provided
            continue
        mapping = SCORES.get(key)
        if mapping:
            # accept direct match; if unknown, skip
            score = mapping.get(str(val))
            if score is None:
                # fallback for numeric-like inputs (e.g., num_floors)
                if key == "num_floors":
                    try:
                        nf = int(val)
                        if nf == 1:
                            score = SCORES["num_floors"]["1"]
                        elif nf == 2:
                            score = SCORES["num_floors"]["2"]
                        elif nf == 3:
                            score = SCORES["num_floors"]["3"]
                        else:
                            score = SCORES["num_floors"][">=4"]
                    except:
                        score = 0.0
                else:
                    score = 0.0
            total += score * w
        else:
            # no mapping: skip
            pass
    # normalisasi ke [-1..1] dengan membagi total_weight
    if total_weight == 0:
        return 0.0
    normalized = total / total_weight
    # clamp
    if normalized > 1: normalized = 1.0
    if normalized < -1: normalized = -1.0
    return normalized

def score_to_richter_and_cf(score: float) -> Dict[str, Any]:
    """
    Map final normalized score to Richter category and certainty.
    Return dict with 'category', 'richter_range', 'cf' (0..1).
    """
    # apply thresholds (example)
    if score >= 0.70:
        category = "Tahan sangat baik"
        richter = ">= 8.0"
    elif score >= 0.40:
        category = "Tahan baik"
        richter = "7.0 - 7.9"
    elif score >= 0.10:
        category = "Cukup tahan"
        richter = "6.0 - 6.9"
    elif score >= -0.10:
        category = "Rentan sedang"
        richter = "5.0 - 5.9"
    else:
        category = "Rentan/Rawan"
        richter = "<= 5.0"

    # certainty: transform score (-1..1) -> (0..1)
    # gunakan |score| sebagai dasar, tapi lebih tinggi score -> lebih yakin
    cf = (score + 1) / 2  # -1 -> 0 ; 1 -> 1
    # adjust cf slightly based on distance from threshold
    cf = max(0.0, min(1.0, cf))
    return {"category": category, "richter": richter, "cf": round(cf, 3)}

def gempa(**inputs) -> Dict[str, Any]:
    """
    inputs: dictionary berisi parameter sesuai daftar di atas.
    returns: dict with hasil, richter_range, cf, detail_score
    """
    # compute base normalized score
    base_score = compute_score(inputs)
    # apply rule-based adjustments
    adj = apply_rule_adjustments(inputs)
    final_score = base_score + adj
    # clamp final score
    if final_score > 1.0: final_score = 1.0
    if final_score < -1.0: final_score = -1.0

    mapres = score_to_richter_and_cf(final_score)

    result_text = f"Kategori: {mapres['category']}. Diperkirakan tahan hingga skala: {mapres['richter']} (CF={mapres['cf']})"

    # saran singkat
    suggestion = []
    if final_score >= 0.4:
        suggestion.append("Bangunan cukup aman menurut parameter yang dimasukkan. Tetap lakukan tinjauan struktur oleh insinyur sipil.")
    elif final_score >= 0.1:
        suggestion.append("Bangunan menunjukkan ketahanan sedang. Pertimbangkan penguatan lokal (penambahan shear wall / bracing).")
    else:
        suggestion.append("Bangunan rentan terhadap gempa. Disarankan konsultasi mendesak dengan insinyur sipil untuk retrofit / penguatan.")

    # rincian untuk UI / debugging
    detail = {
        "base_score": round(base_score, 3),
        "adj": round(adj, 3),
        "final_score": round(final_score, 3),
        "mapping": mapres
    }

    return {"hasil": result_text, "saran": " ".join(suggestion), "detail": detail}
