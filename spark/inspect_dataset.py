import argparse
import json
import time

from pyspark.sql import SparkSession
from pyspark.sql import functions as F


def write_json(spark, path, data):
    jvm = spark.sparkContext._jvm
    conf = spark.sparkContext._jsc.hadoopConfiguration()
    target = jvm.org.apache.hadoop.fs.Path(path)
    stream = target.getFileSystem(conf).create(target, True)
    stream.write(bytearray(json.dumps(data, ensure_ascii=False, default=str), "utf-8"))
    stream.close()


def read_data(spark, args):
    if args.format == "parquet":
        return spark.read.parquet(args.input)

    reader = spark.read.option("mode", "FAILFAST")

    if args.format == "csv":
        return (reader.option("header", True).option("inferSchema", True)
                .option("escape", '"').csv(args.input))

    return reader.option("multiLine", args.multiline).json(args.input)


def inspect(df):
    start = time.time()

    # العدد الكلي والقيم الناقصة بمرور واحد على البيانات
    exprs = [F.count(F.lit(1))]
    for name in df.columns:
        column = F.col("`" + name.replace("`", "``") + "`")
        exprs.append(F.count(F.when(column.isNull(), 1)))

    if "trip_distance" in df.columns:
        exprs.append(F.min("trip_distance"))
        exprs.append(F.max("trip_distance"))

    # أسماء مؤقتة عشان ما يصير تعارض بين الأعمدة
    row = df.agg(*[e.alias("m" + str(i)) for i, e in enumerate(exprs)]).first()
    rows = row[0]

    columns = []
    for i, (name, dtype) in enumerate(df.dtypes):
        nulls = row[i + 1]
        columns.append({
            "name": name,
            "type": dtype,
            "nulls": nulls,
            "null_percent": round(nulls * 100 / rows, 2) if rows else 0,
        })

    distance = None
    if "trip_distance" in df.columns:
        distance = {"min": row[len(exprs) - 2], "max": row[len(exprs) - 1]}

    return {
        "rows": rows,
        "columns_count": len(columns),
        "columns": columns,
        "trip_distance": distance,
        "seconds": round(time.time() - start, 3),
    }


def error_message(e):
    # أخطاء Spark السبب الحقيقي فيها بيكون آخر cause
    cause = getattr(e, "java_exception", None)
    if cause is not None:
        while cause.getCause() is not None:
            cause = cause.getCause()
        text = cause.toString()
    else:
        text = str(e)
    return text.strip().splitlines()[0][:400] if text.strip() else type(e).__name__


def main():
    parser = argparse.ArgumentParser()
    parser.add_argument("--input", required=True)
    parser.add_argument("--format", required=True, choices=["csv", "json", "parquet"])
    parser.add_argument("--output", required=True)
    parser.add_argument("--multiline", action="store_true")
    args = parser.parse_args()

    spark = SparkSession.builder.appName("SparkLab Inspect").getOrCreate()
    output = args.output.rstrip("/")

    try:
        result = inspect(read_data(spark, args))
        write_json(spark, output + "/result.json", result)
    except Exception as e:
        message = error_message(e)
        write_json(spark, output + "/error.json", {"error": message})
        raise
    finally:
        spark.stop()


if __name__ == "__main__":
    main()