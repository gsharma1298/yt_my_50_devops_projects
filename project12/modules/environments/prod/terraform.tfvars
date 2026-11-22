aws_region = "ap-south-1"

environment = "prod"

vpc_cidr = "10.20.0.0/16"

public_subnets = [
  "10.20.1.0/24",
  "10.20.2.0/24"
]

availability_zones = [
  "ap-south-1a",
  "ap-south-1b"
]

instance_type  = "t3.micro"
instance_count = 1

allowed_ssh_cidr = []

tags = {
  Owner    = "Platform-Team"
  Project  = "Project11"
  Critical = "yes"
}
