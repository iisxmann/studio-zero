#!/usr/bin/env python3

import sys
import json
import base64
import warnings
warnings.filterwarnings("ignore")

def main():
    args       = json.loads(base64.b64decode(sys.argv[1]))
    text       = args.get("text", "")
    max_tokens = int(args.get("max_tokens", 150))

    from transformers import T5ForConditionalGeneration, T5Tokenizer
    import os

    cache      = os.environ.get("HF_HUB_CACHE", "/opt/models/hub")
    model_name = "google/flan-t5-base"

    tokenizer = T5Tokenizer.from_pretrained(model_name, cache_dir=cache)
    model     = T5ForConditionalGeneration.from_pretrained(model_name, cache_dir=cache)

    prompt  = f"summarize: {text}"
    inputs  = tokenizer(prompt, return_tensors="pt", max_length=512, truncation=True)
    outputs = model.generate(**inputs, max_new_tokens=max_tokens)

    summary = tokenizer.decode(outputs[0], skip_special_tokens=True)
    print(json.dumps({"summary": summary}))

if __name__ == "__main__":
    main()
