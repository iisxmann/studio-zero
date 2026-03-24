#!/usr/bin/env python3

import sys
import json
import base64
import subprocess
import os
import warnings
warnings.filterwarnings("ignore")

def main():
    args        = json.loads(base64.b64decode(sys.argv[1]))
    text        = args.get("text", "")
    output_path = args.get("output_path", "/tmp/speech.wav")

    piper_bin   = os.environ.get("PIPER_BIN", "/opt/piper/piper")
    model       = "/opt/piper/models/en_US-lessac-medium.onnx"

    os.makedirs(os.path.dirname(output_path), exist_ok=True)

    process = subprocess.run(
        [piper_bin, "--model", model, "--output_file", output_path],
        input=text.encode("utf-8"),
        capture_output=True,
    )

    if process.returncode != 0:
        error = process.stderr.decode()
        print(json.dumps({"error": error}), file=sys.stderr)
        sys.exit(1)

    print(json.dumps({"path": output_path}))

if __name__ == "__main__":
    main()
