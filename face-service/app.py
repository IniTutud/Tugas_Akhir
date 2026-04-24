from flask import Flask, request, jsonify
from flask_cors import CORS
from deepface import DeepFace
import tempfile
import os
import cv2
import numpy as np

app = Flask(__name__)
CORS(app)


@app.route("/health", methods=["GET"])
def health():
    return jsonify({
        "status": "ok",
        "message": "Face service aktif"
    })


@app.route("/analyze-frame", methods=["POST"])
def analyze_frame():
    if "frame" not in request.files:
        return jsonify({
            "ready": False,
            "message": "Frame tidak dikirim"
        }), 400

    frame_file = request.files["frame"]
    frame_path = None

    try:
        with tempfile.NamedTemporaryFile(delete=False, suffix=".jpg") as frame_temp:
            frame_file.save(frame_temp.name)
            frame_path = frame_temp.name

        image = cv2.imread(frame_path)

        if image is None:
            return jsonify({
                "ready": False,
                "message": "Gambar tidak valid"
            })

        gray = cv2.cvtColor(image, cv2.COLOR_BGR2GRAY)

        face_cascade = cv2.CascadeClassifier(
            cv2.data.haarcascades + "haarcascade_frontalface_default.xml"
        )

        faces = face_cascade.detectMultiScale(
            gray,
            scaleFactor=1.1,
            minNeighbors=6,
            minSize=(80, 80)
        )

        if len(faces) == 0:
            return jsonify({
                "ready": False,
                "message": "Wajah belum terdeteksi"
            })

        if len(faces) > 1:
            return jsonify({
                "ready": False,
                "message": "Terdeteksi lebih dari satu wajah"
            })

        x, y, w, h = faces[0]

        image_height, image_width = gray.shape

        center_x = (x + w / 2) / image_width
        center_y = (y + h / 2) / image_height

        face_width_ratio = w / image_width
        face_height_ratio = h / image_height

        face_roi = gray[y:y+h, x:x+w]

        sharpness = cv2.Laplacian(face_roi, cv2.CV_64F).var()
        brightness = float(np.mean(face_roi))

        center_ok = 0.30 <= center_x <= 0.70 and 0.20 <= center_y <= 0.80
        size_ok = 0.18 <= face_width_ratio <= 0.65 and 0.18 <= face_height_ratio <= 0.80
        sharpness_ok = sharpness >= 25
        brightness_ok = 40 <= brightness <= 220

        ready = center_ok and size_ok and sharpness_ok and brightness_ok

        if not center_ok:
            message = "Posisikan wajah ke tengah frame"
        elif not size_ok:
            message = "Jarak wajah belum pas"
        elif not sharpness_ok:
            message = "Wajah kurang jelas, jangan bergerak"
        elif not brightness_ok:
            message = "Pencahayaan kurang baik"
        else:
            message = "Wajah sudah pas dan jelas"

        return jsonify({
            "ready": bool(ready),
            "message": message,
            "face": {
                "x": int(x),
                "y": int(y),
                "width": int(w),
                "height": int(h)
            },
            "sharpness": float(sharpness),
            "brightness": float(brightness)
        })

    except Exception as e:
        return jsonify({
            "ready": False,
            "message": str(e)
        })

    finally:
        if frame_path and os.path.exists(frame_path):
            os.remove(frame_path)


@app.route("/verify", methods=["POST"])
def verify_face():
    if "reference" not in request.files:
        return jsonify({
            "verified": False,
            "error": "File reference tidak dikirim"
        }), 400

    if "captured" not in request.files:
        return jsonify({
            "verified": False,
            "error": "File captured tidak dikirim"
        }), 400

    reference_file = request.files["reference"]
    captured_file = request.files["captured"]

    reference_path = None
    captured_path = None

    try:
        with tempfile.NamedTemporaryFile(delete=False, suffix=".jpg") as reference_temp:
            reference_file.save(reference_temp.name)
            reference_path = reference_temp.name

        with tempfile.NamedTemporaryFile(delete=False, suffix=".jpg") as captured_temp:
            captured_file.save(captured_temp.name)
            captured_path = captured_temp.name

        result = DeepFace.verify(
            img1_path=reference_path,
            img2_path=captured_path,
            model_name="Facenet512",
            detector_backend="opencv",
            enforce_detection=True
        )

        return jsonify({
            "verified": bool(result.get("verified", False)),
            "distance": float(result.get("distance", 999)),
            "threshold": float(result.get("threshold", 0)),
            "model": result.get("model", "Facenet512")
        })

    except Exception as e:
        return jsonify({
            "verified": False,
            "distance": None,
            "threshold": None,
            "error": str(e)
        })

    finally:
        if reference_path and os.path.exists(reference_path):
            os.remove(reference_path)

        if captured_path and os.path.exists(captured_path):
            os.remove(captured_path)


if __name__ == "__main__":
    app.run(host="127.0.0.1", port=5001, debug=True)