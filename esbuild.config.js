import esbuild from "esbuild";
import { sassPlugin } from "esbuild-sass-plugin";
import postcss from "postcss";
import autoprefixer from "autoprefixer";
import postcssPresetEnv from "postcss-preset-env";
import copyStaticFiles from "esbuild-copy-static-files";

await esbuild
  .build({
    entryPoints: ["src/js/*.js", "src/css/*.scss"],
    bundle: true,
    outdir: "dist",
    target: ["es2018"],
    plugins: [
      sassPlugin({
        async transform(source) {
          const { css } = await postcss([
            autoprefixer,
            postcssPresetEnv({ stage: 0 }),
          ]).process(source, { from: undefined });
          return css;
        },
      }),
      copyStaticFiles({
        src: "./src/assets",
        dest: "./dist/",
      }),
      //...
    ],
    //...
    minify: true,
    write: true,
    outbase: "src",
  })
  .then(() => {
    console.log("Watching files...");
  })
  .catch((e) => console.error(e.message));
