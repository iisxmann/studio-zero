#!/usr/bin/env python3

import sys
import json
import base64
import warnings
warnings.filterwarnings("ignore")

def main():
    args     = json.loads(base64.b64decode(sys.argv[1]))
    code     = args.get("code", "")
    language = args.get("language", "unknown")

    import os
    from transformers import AutoModelForCausalLM, AutoTokenizer
    import torch

    cache      = os.environ.get("HF_HUB_CACHE", "/opt/models/hub")
    model_name = "Qwen/Qwen2.5-0.5B-Instruct"

    tokenizer = AutoTokenizer.from_pretrained(model_name, cache_dir=cache)
    model     = AutoModelForCausalLM.from_pretrained(model_name, cache_dir=cache, torch_dtype=torch.float32)

    system_prompt = (
        "You are a code analysis assistant. Analyze the given code for bugs, "
        "potential issues, and improvements. Respond ONLY with valid JSON in this format: "
        '{"issues": [{"line": <number>, "message": "<description>"}], "suggestions": ["<tip>"]}'
    )

    messages = [
        {"role": "system", "content": system_prompt},
        {"role": "user",   "content": f"Language: {language}\n\nCode:\n{code[:3000]}"},
    ]

    text    = tokenizer.apply_chat_template(messages, tokenize=False, add_generation_prompt=True)
    inputs  = tokenizer([text], return_tensors="pt")

    with torch.no_grad():
        outputs = model.generate(**inputs, max_new_tokens=512, temperature=0.3, do_sample=True)

    new_tokens = outputs[0][inputs.input_ids.shape[-1]:]
    response   = tokenizer.decode(new_tokens, skip_special_tokens=True).strip()

    try:
        start = response.find('{')
        end   = response.rfind('}') + 1
        result = json.loads(response[start:end])
    except (json.JSONDecodeError, ValueError):
        result = {"issues": [], "suggestions": [response]}

    print(json.dumps(result))

if __name__ == "__main__":
    main()
