aws_region = "ap-south-1"

environment = "dev"

vpc_cidr = "10.10.0.0/16"

public_subnets = [
  "10.10.1.0/24",
  "10.10.2.0/24"
]

availability_zones = [
  "ap-south-1a",
  "ap-south-1b"
]

instance_type  = "t3.micro"
instance_count = 1

allowed_ssh_cidr = []

tags = {
  Owner   = "Dev-Team"
  Project = "Project11"
}
